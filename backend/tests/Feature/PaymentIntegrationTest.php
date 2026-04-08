<?php

namespace Tests\Feature;

use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_esewa_payment_initiation_renders_official_form(): void
    {
        $this->seed();

        $userId = DB::table('users')->value('id');

        $response = $this->withSession(['user_id' => $userId])->post('/wallet/purchase', [
            'package' => 'starter',
            'gateway' => 'esewa',
        ]);

        $response->assertOk();
        $response->assertSee('Redirecting to eSewa checkout');
        $response->assertSee('https://rc-epay.esewa.com.np/api/epay/main/v2/form', false);
        $this->assertDatabaseHas('payment_transactions', [
            'gateway' => 'esewa',
            'status' => 'pending',
        ]);
    }

    public function test_esewa_signature_uses_normalized_amount_string(): void
    {
        config()->set('payments.esewa.product_code', 'EPAYTEST');
        config()->set('payments.esewa.secret_key', '8gBm/:&EnhH.1/q(');

        $payment = (object) [
            'amount_npr' => 110,
            'external_transaction_id' => 'ab14a8f2b02c3',
        ];

        $formData = app(PaymentGatewayService::class)->buildEsewaFormData($payment);

        $this->assertSame('110', $formData['fields']['total_amount']);
        $this->assertSame('110', $formData['fields']['amount']);
        $this->assertSame('ab14a8f2b02c3', $formData['fields']['transaction_uuid']);
        $this->assertSame('EPAYTEST', $formData['fields']['product_code']);
        $this->assertNotEmpty($formData['fields']['signature']);
    }

    public function test_khalti_payment_initiation_redirects_to_official_payment_url(): void
    {
        config()->set('payments.khalti.secret_key', 'test_secret');

        Http::fake([
            'https://dev.khalti.com/api/v2/epayment/initiate/' => Http::response([
                'pidx' => 'test-pidx-123',
                'payment_url' => 'https://test-pay.khalti.com/?pidx=test-pidx-123',
                'expires_at' => now()->toIso8601String(),
                'expires_in' => 1800,
            ], 200),
        ]);

        $this->seed();
        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'payment_khalti_secret_key'],
            ['setting_value' => 'test_secret', 'created_at' => now(), 'updated_at' => now()]
        );
        $userId = DB::table('users')->value('id');

        $response = $this->withSession(['user_id' => $userId])->post('/wallet/purchase', [
            'package' => 'starter',
            'gateway' => 'khalti',
        ]);

        $response->assertRedirect('https://test-pay.khalti.com/?pidx=test-pidx-123');
        $this->assertDatabaseHas('payment_transactions', [
            'gateway' => 'khalti',
            'status' => 'pending',
        ]);
    }

    public function test_khalti_callback_verifies_lookup_and_credits_coins(): void
    {
        config()->set('payments.khalti.secret_key', 'test_secret');

        Http::fake([
            'https://dev.khalti.com/api/v2/epayment/lookup/' => Http::response([
                'pidx' => 'lookup-pidx',
                'total_amount' => 10000,
                'status' => 'Completed',
                'transaction_id' => 'txn-001',
                'fee' => 0,
                'refunded' => false,
            ], 200),
        ]);

        $this->seed();
        $userId = DB::table('users')->value('id');
        $beforeBalance = DB::table('users')->where('id', $userId)->value('coin_balance');

        $paymentId = DB::table('payment_transactions')->insertGetId([
            'user_id' => $userId,
            'gateway' => 'khalti',
            'external_transaction_id' => 'order-khalti-1',
            'package_name' => 'Starter',
            'amount_npr' => 100,
            'coins_credited' => 10,
            'status' => 'pending',
            'gateway_payload' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get('/payments/khalti/callback?pidx=lookup-pidx&status=Completed&purchase_order_id=order-khalti-1&transaction_id=txn-001&amount=10000&total_amount=10000');

        $response->assertRedirect('/wallet');
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $paymentId,
            'status' => 'completed',
        ]);
        $this->assertEquals($beforeBalance + 10, DB::table('users')->where('id', $userId)->value('coin_balance'));
    }
}
