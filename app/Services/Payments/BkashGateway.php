<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BkashGateway implements PaymentGatewayInterface
{
    protected function baseUrl(): string
    {
        return filter_var(config('services.bkash.sandbox', true), FILTER_VALIDATE_BOOLEAN)
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta'
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta';
    }

    public function key(): string
    {
        return 'bkash';
    }

    public function label(): string
    {
        return 'bKash';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.bkash.app_key'))
            && filled(config('services.bkash.app_secret'))
            && filled(config('services.bkash.username'))
            && filled(config('services.bkash.password'));
    }

    protected function token(): string
    {
        $response = Http::withHeaders([
            'username' => config('services.bkash.username'),
            'password' => config('services.bkash.password'),
        ])->post($this->baseUrl().'/tokenized/checkout/token/grant', [
            'app_key' => config('services.bkash.app_key'),
            'app_secret' => config('services.bkash.app_secret'),
        ]);

        if (! $response->successful() || ! $response->json('id_token')) {
            throw new \RuntimeException('Unable to authenticate with bKash.');
        }

        return $response->json('id_token');
    }

    public function start(Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('bKash is not configured.');
        }

        $response = Http::withToken($this->token())
            ->post($this->baseUrl().'/tokenized/checkout/create', [
                'mode' => '0011',
                'payerReference' => (string) $payment->tenant_id,
                'callbackURL' => route('tenant.billing.payment.return', $payment).'?gateway=bkash',
                'amount' => number_format((float) $payment->amount, 2, '.', ''),
                'currency' => 'BDT',
                'intent' => 'sale',
                'merchantInvoiceNumber' => $payment->gateway_reference,
            ]);

        $data = $response->json();

        if (empty($data['bkashURL'])) {
            throw new \RuntimeException($data['statusMessage'] ?? 'bKash payment could not be created.');
        }

        $payment->update(['payload' => $data]);

        return ['redirect_url' => $data['bkashURL'], 'message' => 'Redirecting to bKash...'];
    }

    public function verifyReturn(Request $request, Payment $payment): ?array
    {
        if (! $this->isConfigured() || ! $request->filled('paymentID')) {
            return null;
        }

        $response = Http::withToken($this->token())
            ->post($this->baseUrl().'/tokenized/checkout/execute', [
                'paymentID' => $request->string('paymentID'),
            ]);

        $data = $response->json();

        if (($data['statusCode'] ?? null) === '0000' && in_array($data['transactionStatus'] ?? '', ['Completed', 'Completed'], true)) {
            return ['status' => 'completed', 'transaction_id' => $data['trxID'] ?? null, 'payload' => $data];
        }

        return null;
    }

    public function verifyWebhook(Request $request): ?array
    {
        // bKash uses synchronous callback execution rather than signed webhooks.
        return null;
    }
}
