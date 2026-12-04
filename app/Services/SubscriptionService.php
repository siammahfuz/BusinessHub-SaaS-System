<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionService
{
    public function __construct(
        protected InvoiceService $invoices,
        protected ActivityLogger $logger,
    ) {}

    public function startTrial(Tenant $tenant, Plan $plan): Subscription
    {
        $trialDays = (int) $plan->trial_days;
        $trialEndsAt = $trialDays > 0 ? now()->addDays($trialDays) : null;

        $subscription = $tenant->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => $trialDays > 0 ? 'trialing' : 'active',
            'billing_cycle' => 'monthly',
            'starts_at' => now(),
            'trial_ends_at' => $trialEndsAt,
            'ends_at' => $trialEndsAt,
            'amount' => 0,
            'currency' => $tenant->currency,
            'auto_renew' => true,
        ]);

        $tenant->update([
            'status' => $trialDays > 0 ? 'trial' : 'active',
            'trial_ends_at' => $trialEndsAt,
        ]);

        return $subscription;
    }

    public function createCheckout(Tenant $tenant, Plan $plan, string $cycle, string $gateway, ?Coupon $coupon = null): array
    {
        if (! $plan->is_active) {
            throw new \RuntimeException('This plan is not available for purchase.');
        }

        $cycle = $cycle === 'yearly' ? 'yearly' : 'monthly';
        $price = (float) $plan->priceFor($cycle);
        $discount = 0.0;

        if ($coupon) {
            if (! $coupon->isValid()) {
                throw new \RuntimeException('This coupon is invalid or has expired.');
            }
            $discount = $coupon->discountFor($price);
        }

        $total = max(0, round($price - $discount, 2));

        return DB::transaction(function () use ($tenant, $plan, $cycle, $gateway, $coupon, $price, $discount, $total) {
            // A free plan is activated by the system immediately; no gateway is involved.
            if ($total <= 0) {
                $subscription = $tenant->subscriptions()->create([
                    'plan_id' => $plan->id,
                    'status' => 'active',
                    'billing_cycle' => $cycle,
                    'starts_at' => now(),
                    'ends_at' => $cycle === 'yearly' ? now()->addYear() : now()->addMonth(),
                    'amount' => 0,
                    'currency' => $tenant->currency,
                    'coupon_id' => $coupon?->id,
                    'auto_renew' => true,
                    'notes' => 'Complimentary plan activated without payment.',
                ]);

                $invoice = $this->invoices->create($tenant, $subscription, $price, $discount);
                $invoice->update(['status' => 'paid', 'paid_at' => now()]);
                $this->activate($subscription);
                $this->logger->log('subscription.activated', "Complimentary plan {$plan->name} activated", $subscription);

                return ['subscription' => $subscription, 'invoice' => $invoice, 'payment' => null];
            }

            $subscription = $tenant->subscriptions()->create([
                'plan_id' => $plan->id,
                'status' => 'pending',
                'billing_cycle' => $cycle,
                'starts_at' => now(),
                'amount' => $total,
                'currency' => $tenant->currency,
                'coupon_id' => $coupon?->id,
                'auto_renew' => true,
            ]);

            $invoice = $this->invoices->create($tenant, $subscription, $price, $discount);
            $payment = $tenant->payments()->create([
                'subscription_id' => $subscription->id,
                'invoice_id' => $invoice->id,
                'gateway' => $gateway,
                'gateway_reference' => (string) Str::uuid(),
                'amount' => $total,
                'currency' => $tenant->currency,
                'status' => 'pending',
            ]);

            $this->logger->log('payment.initiated', "Payment initiated for {$plan->name} ({$cycle})", $payment, ['gateway' => $gateway]);

            return ['subscription' => $subscription, 'invoice' => $invoice, 'payment' => $payment];
        });
    }

    public function activate(Subscription $subscription, ?Payment $payment = null): void
    {
        DB::transaction(function () use ($subscription, $payment) {
            $subscription->refresh();
            $cycle = $subscription->billing_cycle;
            $start = now();

            $subscription->update([
                'status' => 'active',
                'starts_at' => $start,
                'trial_ends_at' => null,
                'ends_at' => $cycle === 'yearly' ? $start->copy()->addYear() : $start->copy()->addMonth(),
                'grace_ends_at' => null,
                'cancelled_at' => null,
            ]);

            $tenant = $subscription->tenant;
            $tenant->update(['status' => 'active', 'trial_ends_at' => null]);

            // Retire any other current subscription for this tenant.
            $tenant->subscriptions()
                ->whereKeyNot($subscription->id)
                ->whereIn('status', ['trialing', 'active', 'past_due', 'pending'])
                ->update(['status' => 'expired', 'ends_at' => now()]);

            if ($payment) {
                $payment->update(['status' => 'completed', 'paid_at' => now()]);
            }

            if ($subscription->invoice && $subscription->invoice->status !== 'paid') {
                $subscription->invoice->update(['status' => 'paid', 'paid_at' => now()]);
            }

            if ($subscription->coupon) {
                $discount = (float) $subscription->invoice->discount;
                $subscription->coupon->increment('used_count');
                CouponUsage::create([
                    'coupon_id' => $subscription->coupon_id,
                    'tenant_id' => $tenant->id,
                    'subscription_id' => $subscription->id,
                    'discount_amount' => $discount,
                    'used_at' => now(),
                ]);
            }

            $this->logger->log('subscription.activated', 'Subscription activated', $subscription);
        });
    }

    public function changePlan(Tenant $tenant, Plan $plan, string $cycle = 'monthly'): Subscription
    {
        $subscription = $tenant->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'billing_cycle' => $cycle,
            'starts_at' => now(),
            'ends_at' => $cycle === 'yearly' ? now()->addYear() : now()->addMonth(),
            'amount' => $plan->priceFor($cycle),
            'currency' => $tenant->currency,
            'auto_renew' => true,
            'notes' => 'Plan changed by platform administrator.',
        ]);

        $tenant->subscriptions()->whereKeyNot($subscription->id)->whereIn('status', ['trialing', 'active', 'past_due', 'pending'])
            ->update(['status' => 'expired', 'ends_at' => now()]);

        $tenant->update(['status' => 'active', 'trial_ends_at' => null]);
        $this->invoices->create($tenant, $subscription, (float) $subscription->amount, 0);
        $this->logger->log('subscription.changed', "Plan changed to {$plan->name} by administrator", $subscription);

        return $subscription;
    }

    public function extend(Tenant $tenant, int $days): ?Subscription
    {
        $subscription = $tenant->activeSubscription ?? $tenant->currentSubscription;

        if (! $subscription) {
            return null;
        }

        $base = $subscription->ends_at && $subscription->ends_at->isFuture() ? $subscription->ends_at : now();
        $subscription->update([
            'status' => 'active',
            'ends_at' => $base->copy()->addDays($days),
            'grace_ends_at' => null,
        ]);
        $tenant->update(['status' => 'active']);
        $this->logger->log('subscription.extended', "Subscription extended by {$days} days", $subscription);

        return $subscription->fresh();
    }

    public function cancel(Tenant $tenant): void
    {
        $subscription = $tenant->activeSubscription ?? $tenant->currentSubscription;

        if (! $subscription) {
            return;
        }

        $subscription->update(['auto_renew' => false, 'cancelled_at' => now()]);
        $this->logger->log('subscription.cancelled', 'Subscription cancellation requested', $subscription);
    }

    public function resume(Tenant $tenant): void
    {
        $subscription = $tenant->activeSubscription ?? $tenant->currentSubscription;

        if (! $subscription) {
            return;
        }

        $subscription->update(['auto_renew' => true, 'cancelled_at' => null]);
        $this->logger->log('subscription.resumed', 'Subscription renewal resumed', $subscription);
    }

    /**
     * Move expired subscriptions through grace period and final expiration.
     */
    public function processExpirations(): int
    {
        $graceDays = (int) config('businesshub.grace_period_days', 7);
        $processed = 0;

        Subscription::with('tenant')
            ->whereIn('status', ['trialing', 'active', 'past_due'])
            ->whereNotNull('ends_at')
            ->where('ends_at', '<', now())
            ->chunkById(100, function ($subscriptions) use ($graceDays, &$processed) {
                foreach ($subscriptions as $subscription) {
                    $tenant = $subscription->tenant;

                    if ($subscription->status !== 'past_due' && (! $subscription->grace_ends_at || $subscription->grace_ends_at->isFuture())) {
                        $subscription->update([
                            'status' => 'past_due',
                            'grace_ends_at' => $subscription->grace_ends_at ?? now()->addDays($graceDays),
                        ]);
                        $tenant?->update(['status' => 'expired']);
                    } elseif ($subscription->grace_ends_at && $subscription->grace_ends_at->isPast()) {
                        $subscription->update(['status' => 'expired']);
                        $tenant?->update(['status' => 'expired']);
                    }

                    $processed++;
                }
            });

        return $processed;
    }
}
