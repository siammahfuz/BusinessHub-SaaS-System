<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

class NagadGateway implements PaymentGatewayInterface
{
    public function key(): string
    {
        return 'nagad';
    }

    public function label(): string
    {
        return 'Nagad';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.nagad.merchant_id'))
            && filled(config('services.nagad.merchant_private_key'));
    }

    public function start(Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('Nagad requires merchant credentials and RSA keys that are not configured.');
        }

        throw new \RuntimeException('Nagad checkout requires the merchant RSA integration keys. Configure NAGAD_MERCHANT_ID and NAGAD_MERCHANT_PRIVATE_KEY and complete merchant onboarding before enabling this gateway.');
    }

    public function verifyReturn(Request $request, Payment $payment): ?array
    {
        if (! $this->isConfigured() || ! $request->filled('payment_ref_id') || ! $request->filled('signature')) {
            return null;
        }

        $publicKey = @file_get_contents(config('services.nagad.public_key_path'));

        if (! $publicKey) {
            return null;
        }

        $payload = $request->input('payment_ref_id').$request->input('status').$request->input('statusCode').$request->input('message');
        $verified = openssl_verify($payload, base64_decode((string) $request->input('signature')), $publicKey, OPENSSL_ALGO_SHA256);

        if ($verified !== 1 || $request->input('status') !== 'Success') {
            return null;
        }

        return ['status' => 'completed', 'transaction_id' => $request->input('payment_ref_id'), 'payload' => $request->all()];
    }

    public function verifyWebhook(Request $request): ?array
    {
        $paymentRef = $request->input('payment_ref_id');
        $payment = Payment::where('gateway', 'nagad')->where('gateway_reference', $paymentRef)->first();

        if (! $payment) {
            return null;
        }

        $verified = $this->verifyReturn($request, $payment);

        return $verified ? array_merge($verified, ['payment' => $payment]) : null;
    }
}
