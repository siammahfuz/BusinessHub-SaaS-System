<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PayPalGateway implements PaymentGatewayInterface
{
    protected function baseUrl(): string
    {
        return config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function key(): string
    {
        return 'paypal';
    }

    public function label(): string
    {
        return 'PayPal';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.paypal.client_id')) && filled(config('services.paypal.secret'));
    }

    protected function accessToken(): string
    {
        $response = Http::asForm()
            ->withBasicAuth(config('services.paypal.client_id'), config('services.paypal.secret'))
            ->post($this->baseUrl().'/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        if (! $response->successful()) {
            throw new \RuntimeException('Unable to authenticate with PayPal.');
        }

        return $response->json('access_token');
    }

    public function start(Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('PayPal is not configured. Add PAYPAL_CLIENT_ID and PAYPAL_SECRET.');
        }

        $response = Http::withToken($this->accessToken())
            ->post($this->baseUrl().'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'custom_id' => (string) $payment->gateway_reference,
                    'description' => 'Subscription: '.($payment->subscription?->plan?->name ?? 'BusinessHub'),
                    'amount' => [
                        'currency_code' => strtoupper($payment->currency),
                        'value' => number_format((float) $payment->amount, 2, '.', ''),
                    ],
                ]],
                'application_context' => [
                    'return_url' => route('tenant.billing.payment.return', $payment).'?gateway=paypal',
                    'cancel_url' => route('tenant.billing.index', ['payment_cancelled' => 1]),
                    'user_action' => 'PAY_NOW',
                ],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('PayPal order could not be created.');
        }

        $order = $response->json();
        $payment->update(['gateway_reference' => $order['id'], 'payload' => $order]);
        $approve = collect($order['links'] ?? [])->firstWhere('rel', 'approve');

        return ['redirect_url' => $approve['href'] ?? null, 'message' => 'Redirecting to PayPal...'];
    }

    public function verifyReturn(Request $request, Payment $payment): ?array
    {
        if (! $this->isConfigured() || ! $request->filled('token')) {
            return null;
        }

        $response = Http::withToken($this->accessToken())
            ->withBody('{}', 'application/json')
            ->post($this->baseUrl().'/v2/checkout/orders/'.$request->string('token').'/capture');

        $order = $response->json();

        if (($order['status'] ?? null) === 'COMPLETED') {
            $captureId = $order['purchase_units'][0]['payments']['captures'][0]['id'] ?? $order['id'];

            return ['status' => 'completed', 'transaction_id' => $captureId, 'payload' => $order];
        }

        return null;
    }

    public function verifyWebhook(Request $request): ?array
    {
        if (! $this->isConfigured() || ! filled(config('services.paypal.webhook_id'))) {
            return null;
        }

        $verification = Http::withToken($this->accessToken())
            ->post($this->baseUrl().'/v1/notifications/verify-webhook-signature', [
                'auth_algo' => $request->header('PAYPAL-AUTH-ALGO'),
                'cert_url' => $request->header('PAYPAL-CERT-URL'),
                'transmission_id' => $request->header('PAYPAL-TRANSMISSION-ID'),
                'transmission_sig' => $request->header('PAYPAL-TRANSMISSION-SIG'),
                'transmission_time' => $request->header('PAYPAL-TRANSMISSION-TIME'),
                'webhook_id' => config('services.paypal.webhook_id'),
                'webhook_event' => $request->json()->all(),
            ]);

        if (($verification->json('verification_status') ?? null) !== 'SUCCESS') {
            return null;
        }

        $event = $request->json()->all();

        if (! in_array($event['event_type'] ?? '', ['PAYMENT.CAPTURE.COMPLETED', 'CHECKOUT.ORDER.COMPLETED'], true)) {
            return null;
        }

        $resource = $event['resource'] ?? [];
        $reference = $resource['custom_id']
            ?? ($resource['purchase_units'][0]['custom_id'] ?? null);

        if (! $reference) {
            return null;
        }

        $payment = Payment::where('gateway', 'paypal')->where('gateway_reference', $reference)->first()
            ?? Payment::where('gateway', 'paypal')->where('gateway_reference', $resource['id'] ?? '')->first();

        if (! $payment) {
            return null;
        }

        return ['payment' => $payment, 'status' => 'completed', 'transaction_id' => $resource['id'] ?? null, 'payload' => $event];
    }
}
