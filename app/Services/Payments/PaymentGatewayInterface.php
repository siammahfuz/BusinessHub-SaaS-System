<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function key(): string;

    public function label(): string;

    public function isConfigured(): bool;

    /**
     * Begin a hosted checkout. Returns an array with an optional redirect_url.
     */
    public function start(Payment $payment): array;

    /**
     * Verify a gateway return/callback and return completed/failed status, or null when unverified.
     * Return shape: ['status' => 'completed'|'failed', 'transaction_id' => string, 'payload' => array]
     */
    public function verifyReturn(Request $request, Payment $payment): ?array;

    /**
     * Verify an incoming webhook. Never trust an unsigned payload.
     */
    public function verifyWebhook(Request $request): ?array;
}
