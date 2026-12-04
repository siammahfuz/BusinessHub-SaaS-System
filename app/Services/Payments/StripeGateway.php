<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StripeGateway implements PaymentGatewayInterface
{
    public function key(): string
    {
        return 'stripe';
    }

    public function label(): string
    {
        return 'Stripe';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret'));
    }

    public function start(Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('Stripe is not configured. Add STRIPE_SECRET to your environment.');
        }

        $plan = $payment->subscription?->plan;
        $response = Http::withToken(config('services.stripe.secret'))
            ->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'client_reference_id' => (string) $payment->id,
                'success_url' => route('tenant.billing.payment.return', $payment).'?gateway=stripe&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('tenant.billing.index', ['payment_cancelled' => 1]),
                'metadata[payment_reference]' => $payment->gateway_reference,
                'line_items[0][quantity]' => 1,
                'line_items[0][price_data][currency]' => strtolower($payment->currency),
                'line_items[0][price_data][unit_amount]' => (int) round(((float) $payment->amount) * 100),
                'line_items[0][price_data][product_data][name]' => 'Subscription: '.($plan?->name ?? 'BusinessHub'),
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Stripe checkout could not be created: '.($response->json('error.message') ?? 'Unknown error'));
        }

        $session = $response->json();
        $payment->update([
            'gateway_reference' => $session['id'],
            'payload' => $session,
        ]);

        return ['redirect_url' => $session['url'] ?? null, 'message' => 'Redirecting to Stripe checkout...'];
    }

    public function verifyReturn(Request $request, Payment $payment): ?array
    {
        if (! $this->isConfigured() || ! $request->filled('session_id')) {
            return null;
        }

        $session = Http::withToken(config('services.stripe.secret'))
            ->get('https://api.stripe.com/v1/checkout/sessions/'.$request->string('session_id'))
            ->json();

        if (($session['payment_status'] ?? null) === 'paid'
            && (string) ($session['metadata']['payment_reference'] ?? '') === (string) $payment->gateway_reference) {
            return [
                'status' => 'completed',
                'transaction_id' => $session['payment_intent'] ?? $session['id'],
                'payload' => $session,
            ];
        }

        return null;
    }

    public function verifyWebhook(Request $request): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $secret = (string) config('services.stripe.webhook_secret');
        $header = (string) $request->header('Stripe-Signature');

        if ($secret === '' || $header === '') {
            return null;
        }

        $parts = collect(explode(',', $header))->mapWithKeys(function ($part) {
            [$key, $value] = array_pad(explode('=', $part, 2), 2, null);

            return [$key => $value];
        });

        $timestamp = (int) $parts->get('t');
        $signature = (string) $parts->get('v1');

        if (! $timestamp || ! $signature || abs(time() - $timestamp) > 300) {
            return null;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);

        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $event = $request->json()->all();
        $object = $event['data']['object'] ?? [];
        $reference = $object['metadata']['payment_reference'] ?? $object['client_reference_id'] ?? null;

        if (! $reference) {
            return null;
        }

        $payment = Payment::where('gateway', 'stripe')->where('gateway_reference', $reference)->first();

        if (! $payment) {
            return null;
        }

        $completed = in_array($event['type'] ?? '', ['checkout.session.completed', 'payment_intent.succeeded'], true)
            && in_array($object['payment_status'] ?? 'paid', ['paid', 'no_payment_required'], true);

        return [
            'payment' => $payment,
            'status' => $completed ? 'completed' : 'failed',
            'transaction_id' => $object['payment_intent'] ?? $object['id'] ?? null,
            'payload' => $event,
        ];
    }
}
