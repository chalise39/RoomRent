<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentGatewayService
{
    public function __construct(
        private readonly MarketplaceService $marketplace,
        private readonly HttpFactory $http
    ) {
    }

    public function createPendingPayment(int $userId, string $gateway, array $package): object
    {
        $uuid = now()->format('ymdHis').'-'.random_int(1000, 9999);

        $paymentId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $userId,
            'gateway' => $gateway,
            'external_transaction_id' => $uuid,
            'package_name' => $package['name'],
            'amount_npr' => $package['price'],
            'coins_credited' => $package['coins'],
            'status' => 'pending',
            'gateway_payload' => json_encode(['package' => $package]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('payment_transactions')->find($paymentId);
    }

    public function buildEsewaFormData(object $payment): array
    {
        $productCode = (string) $this->marketplace->getSetting('payment_esewa_product_code', config('payments.esewa.product_code'));
        $totalAmount = $this->formatEsewaAmount($payment->amount_npr);
        $message = 'total_amount='.$totalAmount.',transaction_uuid='.$payment->external_transaction_id.',product_code='.$productCode;

        return [
            'action' => $this->esewaFormUrl(),
            'fields' => [
                'amount' => $totalAmount,
                'tax_amount' => '0',
                'total_amount' => $totalAmount,
                'transaction_uuid' => $payment->external_transaction_id,
                'product_code' => $productCode,
                'product_service_charge' => '0',
                'product_delivery_charge' => '0',
                'success_url' => route('payments.esewa.success'),
                'failure_url' => route('payments.esewa.failure'),
                'signed_field_names' => 'total_amount,transaction_uuid,product_code',
                'signature' => base64_encode(hash_hmac('sha256', $message, $this->esewaSecretKey(), true)),
            ],
        ];
    }

    public function verifyEsewaSuccess(?string $encodedPayload): object
    {
        if (! $encodedPayload) {
            throw new RuntimeException('Missing eSewa payload.');
        }

        $decoded = json_decode(base64_decode($encodedPayload, true) ?: '', true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Invalid eSewa response payload.');
        }

        $message = 'transaction_code='.$decoded['transaction_code'].',status='.$decoded['status'].',total_amount='.$decoded['total_amount'].',transaction_uuid='.$decoded['transaction_uuid'].',product_code='.$decoded['product_code'].',signed_field_names='.$decoded['signed_field_names'];
        $expectedSignature = base64_encode(hash_hmac('sha256', $message, $this->esewaSecretKey(), true));

        if (($decoded['signature'] ?? null) !== $expectedSignature) {
            throw new RuntimeException('eSewa response signature mismatch.');
        }

        $statusResponse = $this->http->get($this->esewaStatusUrl(), [
            'product_code' => $decoded['product_code'],
            'total_amount' => $decoded['total_amount'],
            'transaction_uuid' => $decoded['transaction_uuid'],
        ])->throw()->json();

        if (($statusResponse['status'] ?? null) !== 'COMPLETE') {
            throw new RuntimeException('eSewa transaction is not complete.');
        }

        return $this->completePaymentByExternalId(
            $decoded['transaction_uuid'],
            'esewa',
            $statusResponse['refId'] ?? $decoded['transaction_code'] ?? null,
            $statusResponse
        );
    }

    public function initiateKhalti(object $payment): array
    {
        $payload = [
            'return_url' => route('payments.khalti.callback'),
            'website_url' => $this->khaltiWebsiteUrl(),
            'amount' => (int) round($payment->amount_npr * 100),
            'purchase_order_id' => $payment->external_transaction_id,
            'purchase_order_name' => $payment->package_name.' Coins',
            'customer_info' => [
                'name' => DB::table('users')->where('id', $payment->user_id)->value('full_name'),
                'email' => DB::table('users')->where('id', $payment->user_id)->value('email'),
                'phone' => DB::table('users')->where('id', $payment->user_id)->value('phone'),
            ],
        ];

        $response = $this->http->withHeaders([
            'Authorization' => 'Key '.$this->khaltiSecretKey(),
        ])->post($this->khaltiBaseUrl().'/epayment/initiate/', $payload)->throw()->json();

        DB::table('payment_transactions')->where('id', $payment->id)->update([
            'gateway_payload' => json_encode(array_merge(json_decode($payment->gateway_payload ?: '{}', true), ['initiate_response' => $response])),
            'updated_at' => now(),
        ]);

        return $response;
    }

    public function verifyKhaltiCallback(array $callback): object
    {
        $pidx = $callback['pidx'] ?? null;

        if (! $pidx) {
            throw new RuntimeException('Missing Khalti pidx.');
        }

        $response = $this->http->withHeaders([
            'Authorization' => 'Key '.$this->khaltiSecretKey(),
        ])->post($this->khaltiBaseUrl().'/epayment/lookup/', [
            'pidx' => $pidx,
        ])->throw()->json();

        if (($response['status'] ?? null) !== 'Completed') {
            throw new RuntimeException('Khalti transaction is not completed.');
        }

        $payment = DB::table('payment_transactions')
            ->where('external_transaction_id', $callback['purchase_order_id'] ?? null)
            ->where('gateway', 'khalti')
            ->first();

        if (! $payment) {
            throw new RuntimeException('Matching Khalti payment not found.');
        }

        if ((int) ($response['total_amount'] ?? 0) !== (int) round($payment->amount_npr * 100)) {
            throw new RuntimeException('Khalti amount mismatch.');
        }

        return $this->completePayment(
            $payment,
            $response['transaction_id'] ?? $callback['transaction_id'] ?? $pidx,
            array_merge($callback, ['lookup' => $response])
        );
    }

    public function failPaymentByExternalId(string $externalId, string $reason): void
    {
        DB::table('payment_transactions')
            ->where('external_transaction_id', $externalId)
            ->update([
                'status' => 'failed',
                'gateway_payload' => json_encode(['failure_reason' => $reason]),
                'updated_at' => now(),
            ]);
    }

    private function completePaymentByExternalId(string $externalId, string $gateway, ?string $gatewayTransactionId, array $payload): object
    {
        $payment = DB::table('payment_transactions')
            ->where('external_transaction_id', $externalId)
            ->where('gateway', $gateway)
            ->first();

        if (! $payment) {
            throw new RuntimeException('Payment record not found.');
        }

        return $this->completePayment($payment, $gatewayTransactionId, $payload);
    }

    private function completePayment(object $payment, ?string $gatewayTransactionId, array $payload): object
    {
        if ($payment->status !== 'completed') {
            DB::transaction(function () use ($payment, $gatewayTransactionId, $payload) {
                DB::table('payment_transactions')->where('id', $payment->id)->update([
                    'status' => 'completed',
                    'external_transaction_id' => $payment->external_transaction_id,
                    'gateway_payload' => json_encode($payload),
                    'updated_at' => now(),
                ]);

                $this->marketplace->addCoins(
                    $payment->user_id,
                    (int) $payment->coins_credited,
                    'purchase',
                    "{$payment->package_name} pack purchased via ".ucfirst($payment->gateway),
                    'payment',
                    $payment->id
                );

                $this->marketplace->notifyUser(
                    $payment->user_id,
                    'wallet',
                    'Coins added',
                    "{$payment->coins_credited} coins were credited successfully.",
                    'payment',
                    $payment->id
                );
            });
        }

        if ($gatewayTransactionId) {
            DB::table('payment_transactions')->where('id', $payment->id)->update([
                'gateway_payload' => json_encode($payload),
                'updated_at' => now(),
            ]);
        }

        return DB::table('payment_transactions')->find($payment->id);
    }

    private function esewaFormUrl(): string
    {
        return $this->esewaEnvironment() === 'production'
            ? config('payments.esewa.production_form_url')
            : config('payments.esewa.sandbox_form_url');
    }

    private function esewaStatusUrl(): string
    {
        return $this->esewaEnvironment() === 'production'
            ? config('payments.esewa.production_status_url')
            : config('payments.esewa.sandbox_status_url');
    }

    private function khaltiBaseUrl(): string
    {
        return $this->khaltiEnvironment() === 'production'
            ? config('payments.khalti.production_base_url')
            : config('payments.khalti.sandbox_base_url');
    }

    private function formatEsewaAmount(float|string $amount): string
    {
        $normalized = number_format((float) $amount, 2, '.', '');
        $normalized = rtrim(rtrim($normalized, '0'), '.');

        return $normalized === '' ? '0' : $normalized;
    }

    private function esewaEnvironment(): string
    {
        return (string) $this->marketplace->getSetting('payment_esewa_environment', config('payments.esewa.environment'));
    }

    private function esewaSecretKey(): string
    {
        return (string) $this->marketplace->getSetting('payment_esewa_secret_key', config('payments.esewa.secret_key'));
    }

    private function khaltiEnvironment(): string
    {
        return (string) $this->marketplace->getSetting('payment_khalti_environment', config('payments.khalti.environment'));
    }

    private function khaltiWebsiteUrl(): string
    {
        return (string) $this->marketplace->getSetting('payment_khalti_website_url', config('payments.khalti.website_url'));
    }

    private function khaltiSecretKey(): string
    {
        return (string) $this->marketplace->getSetting('payment_khalti_secret_key', config('payments.khalti.secret_key'));
    }
}
