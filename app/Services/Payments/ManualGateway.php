<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

class ManualGateway implements PaymentGatewayInterface
{
    public function key(): string
    {
        return 'manual';
    }

    public function label(): string
    {
        return 'Bank Transfer / Manual';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function start(Payment $payment): array
    {
        return [
            'redirect_url' => null,
            'message' => 'Your payment is pending manual verification. A platform administrator will review and approve it.',
        ];
    }

    public function verifyReturn(Request $request, Payment $payment): ?array
    {
        return null;
    }

    public function verifyWebhook(Request $request): ?array
    {
        return null;
    }
}
