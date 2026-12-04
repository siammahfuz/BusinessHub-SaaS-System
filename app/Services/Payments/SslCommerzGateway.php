<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SslCommerzGateway implements PaymentGatewayInterface
{
    protected function baseUrl(): string
    {
        return filter_var(config('services.sslcommerz.sandbox', true), FILTER_VALIDATE_BOOLEAN)
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    public function key(): string
    {
        return 'sslcommerz';
    }

    public function label(): string
    {
        return 'SSLCommerz';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.sslcommerz.store_id')) && filled(config('services.sslcommerz.store_password'));
    }

    public function start(Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('SSLCommerz is not configured. Add store credentials.');
        }

        $response = Http::asForm()->post($this->baseUrl().'/gwprocess/v4/api.php', [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'total_amount' => number_format((float) $payment->amount, 2, '.', ''),
            'currency' => strtoupper($payment->currency),
            'tran_id' => $payment->gateway_reference,
            'success_url' => route('tenant.billing.payment.return', $payment).'?gateway=sslcommerz',
            'fail_url' => route('tenant.billing.payment.return', $payment).'?gateway=sslcommerz',
            'cancel_url' => route('tenant.billing.index', ['payment_cancelled' => 1]),
            'ipn_url' => route('webhooks.payment', 'sslcommerz'),
            'cus_name' => $payment->tenant?->name ?? 'Customer',
            'cus_email' => $payment->tenant?->email ?? 'customer@example.com',
            'cus_phone' => $payment->tenant?->phone ?? '0000000000',
            'cus_add1' => $payment->tenant?->address ?? 'N/A',
            'cus_city' => $payment->tenant?->country ?? 'N/A',
            'cus_country' => $payment->tenant?->country ?? 'N/A',
            'shipping_method' => 'NO',
            'product_name' => 'Subscription',
            'product_category' => 'SaaS',
            'product_profile' => 'general',
        ]);

        $data = $response->json();

        if (($data['status'] ?? null) !== 'SUCCESS' || empty($data['GatewayPageURL'])) {
            throw new \RuntimeException($data['failedreason'] ?? 'SSLCommerz session could not be created.');
        }

        $payment->update(['payload' => $data]);

        return ['redirect_url' => $data['GatewayPageURL'], 'message' => 'Redirecting to SSLCommerz...'];
    }

    protected function validate(string $valId): ?array
    {
        if (! $this->isConfigured() || $valId === '') {
            return null;
        }

        $response = Http::get($this->baseUrl().'/validator/api/validationserverAPI.php', [
            'val_id' => $valId,
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'format' => 'json',
        ]);

        $data = $response->json();

        return in_array($data['status'] ?? '', ['VALID', 'VALIDATED'], true) ? $data : null;
    }

    public function verifyReturn(Request $request, Payment $payment): ?array
    {
        $data = $this->validate((string) $request->input('val_id'));

        if (! $data || (string) ($data['tran_id'] ?? '') !== (string) $payment->gateway_reference) {
            return null;
        }

        if (abs((float) ($data['amount'] ?? 0) - (float) $payment->amount) > 1) {
            return null;
        }

        return ['status' => 'completed', 'transaction_id' => $data['bank_tran_id'] ?? $data['val_id'], 'payload' => $data];
    }

    public function verifyWebhook(Request $request): ?array
    {
        $data = $this->validate((string) $request->input('val_id'));

        if (! $data || ! in_array($data['status'] ?? '', ['VALID', 'VALIDATED'], true)) {
            return null;
        }

        $payment = Payment::where('gateway', 'sslcommerz')->where('gateway_reference', $data['tran_id'] ?? '')->first();

        if (! $payment) {
            return null;
        }

        return ['payment' => $payment, 'status' => 'completed', 'transaction_id' => $data['bank_tran_id'] ?? null, 'payload' => $data];
    }
}
