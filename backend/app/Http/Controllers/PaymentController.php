<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceService;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(
        private readonly MarketplaceService $marketplace,
        private readonly PaymentGatewayService $payments
    ) {
    }

    public function initiate(Request $request)
    {
        $data = $request->validate([
            'package' => ['required', Rule::in(array_keys($this->marketplace->getPackages()))],
            'gateway' => ['required', Rule::in(array_keys($this->marketplace->getGateways()))],
        ]);

        $userId = (int) $request->session()->get('user_id');
        $package = $this->marketplace->getPackages()[$data['package']];
        $payment = $this->payments->createPendingPayment($userId, $data['gateway'], $package);

        if ($data['gateway'] === 'esewa') {
            $formData = $this->payments->buildEsewaFormData($payment);

            return view('wallet.redirect-esewa', [
                'payment' => $payment,
                'formAction' => $formData['action'],
                'fields' => $formData['fields'],
            ]);
        }

        if (! $this->marketplace->getSetting('payment_khalti_secret_key', config('payments.khalti.secret_key'))) {
            $this->payments->failPaymentByExternalId($payment->external_transaction_id, 'Missing Khalti secret key.');

            return redirect()->route('wallet.show')->with('error', 'Khalti secret key is not configured.');
        }

        try {
            $response = $this->payments->initiateKhalti($payment);
        } catch (\Throwable $e) {
            $this->payments->failPaymentByExternalId($payment->external_transaction_id, $e->getMessage());

            return redirect()->route('wallet.show')->with('error', 'Unable to initiate Khalti payment.');
        }

        return redirect()->away($response['payment_url']);
    }

    public function esewaSuccess(Request $request)
    {
        try {
            $payment = $this->payments->verifyEsewaSuccess($request->query('data'));
        } catch (RuntimeException $e) {
            return redirect()->route('wallet.show')->with('error', $e->getMessage());
        }

        return redirect()->route('wallet.show')->with('success', "eSewa payment completed for {$payment->package_name}.");
    }

    public function esewaFailure(Request $request)
    {
        if ($uuid = $request->query('transaction_uuid')) {
            $this->payments->failPaymentByExternalId($uuid, 'eSewa payment failed or was canceled.');
        }

        return redirect()->route('wallet.show')->with('error', 'eSewa payment failed or was canceled.');
    }

    public function khaltiCallback(Request $request)
    {
        try {
            $payment = $this->payments->verifyKhaltiCallback($request->all());
        } catch (RuntimeException $e) {
            return redirect()->route('wallet.show')->with('error', $e->getMessage());
        }

        return redirect()->route('wallet.show')->with('success', "Khalti payment completed for {$payment->package_name}.");
    }

    public function show(Request $request)
    {
        $userId = (int) $request->session()->get('user_id');

        return view('wallet.show', [
            'user' => DB::table('users')->find($userId),
            'packages' => $this->marketplace->getPackages(),
            'gateways' => $this->marketplace->getGateways(),
            'payments' => DB::table('payment_transactions')->where('user_id', $userId)->latest('id')->limit(10)->get(),
            'transactions' => DB::table('coin_transactions')->where('user_id', $userId)->latest('id')->limit(10)->get(),
        ]);
    }

    public function debugEsewa(Request $request)
    {
        $request->validate([
            'package' => ['nullable', Rule::in(array_keys($this->marketplace->getPackages()))],
        ]);

        $userId = (int) $request->session()->get('user_id');
        $packageKey = $request->input('package', 'starter');
        $package = $this->marketplace->getPackages()[$packageKey];
        $payment = $this->payments->createPendingPayment($userId, 'esewa', $package);
        $formData = $this->payments->buildEsewaFormData($payment);

        return view('wallet.debug-esewa', [
            'payment' => $payment,
            'packageKey' => $packageKey,
            'package' => $package,
            'config' => [
                'environment' => $this->marketplace->getSetting('payment_esewa_environment', config('payments.esewa.environment')),
                'product_code' => $this->marketplace->getSetting('payment_esewa_product_code', config('payments.esewa.product_code')),
                'secret_key_length' => strlen((string) $this->marketplace->getSetting('payment_esewa_secret_key', config('payments.esewa.secret_key'))),
                'form_url' => $formData['action'],
                'app_url' => config('app.url'),
            ],
            'fields' => $formData['fields'],
            'signature_message' => 'total_amount='.$formData['fields']['total_amount'].',transaction_uuid='.$formData['fields']['transaction_uuid'].',product_code='.$formData['fields']['product_code'],
        ]);
    }
}
