<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        protected PaymentGatewayManager $gateways,
        protected SubscriptionService $subscriptions,
        protected ActivityLogger $logger,
    ) {}

    /**
     * Start a pending payment through its gateway. Real payment status is never
     * changed here: it changes only after a verified gateway callback/webhook
     * or an explicit manual approval by an authorised administrator.
     */
    public function start(Payment $payment): array
    {
        if ($payment->status !== 'pending') {
            throw new \RuntimeException('This payment is no longer pending.');
        }

        $gateway = $this->gateways->resolve($payment->gateway);

        if (! $gateway->isConfigured()) {
            throw new \RuntimeException($gateway->label().' is not configured. Please choose another payment method.');
        }

        return $gateway->start($payment);
    }

    public function complete(Payment $payment, string $transactionId, array $payload = [], ?User $approver = null): void
    {
        DB::transaction(function () use ($payment, $transactionId, $payload, $approver) {
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, ['pending', 'failed'], true)) {
                throw new \RuntimeException('Payment was already processed.');
            }

            $locked->update([
                'status' => 'completed',
                'transaction_id' => $transactionId,
                'paid_at' => now(),
                'payload' => $payload ?: $locked->payload,
                'approved_by' => $approver?->id,
            ]);

            if ($locked->invoice) {
                $locked->invoice->update(['status' => 'paid', 'paid_at' => now()]);
            }

            if ($locked->subscription) {
                $this->subscriptions->activate($locked->subscription->fresh(), $locked->fresh());
            }

            $this->logger->log('payment.completed', "Payment {$locked->id} completed via {$locked->gateway}", $locked);
        });
    }

    public function fail(Payment $payment, string $reason, array $payload = []): void
    {
        $payment->update([
            'status' => 'failed',
            'failure_reason' => $reason,
            'payload' => $payload ?: $payment->payload,
        ]);

        if ($payment->subscription && $payment->subscription->status === 'pending') {
            $payment->subscription->update(['status' => 'expired']);
        }

        $this->logger->log('payment.failed', "Payment {$payment->id} failed: {$reason}", $payment);
    }

    public function approveManual(Payment $payment, User $admin): void
    {
        if ($payment->status !== 'pending') {
            throw new \RuntimeException('Only pending payments can be approved.');
        }

        $this->complete($payment->fresh(), 'MANUAL-'.$payment->id, ['approved_by' => $admin->id, 'approved_at' => now()->toIso8601String()], $admin);
    }

    public function rejectManual(Payment $payment, User $admin, string $reason): void
    {
        if ($payment->status !== 'pending') {
            throw new \RuntimeException('Only pending payments can be rejected.');
        }

        $payment->update([
            'status' => 'rejected',
            'failure_reason' => $reason,
            'approved_by' => $admin->id,
        ]);

        if ($payment->subscription && $payment->subscription->status === 'pending') {
            $payment->subscription->update(['status' => 'expired']);
        }

        $this->logger->log('payment.rejected', "Payment {$payment->id} rejected: {$reason}", $payment);
    }

    public function handleReturn(string $gatewayKey, Payment $payment, Request $request): ?array
    {
        return $this->gateways->resolve($gatewayKey)->verifyReturn($request, $payment);
    }

    public function handleWebhook(string $gatewayKey, Request $request): ?Payment
    {
        $result = $this->gateways->resolve($gatewayKey)->verifyWebhook($request);

        if (! $result) {
            return null;
        }

        /** @var Payment|null $payment */
        $payment = $result['payment'] ?? null;

        if (! $payment) {
            return null;
        }

        if (($result['status'] ?? null) === 'completed') {
            $this->complete($payment, (string) ($result['transaction_id'] ?? ''), $result['payload'] ?? []);
        } elseif (($result['status'] ?? null) === 'failed') {
            $this->fail($payment, 'Gateway reported a failed payment.', $result['payload'] ?? []);
        }

        return $payment->fresh();
    }
}
