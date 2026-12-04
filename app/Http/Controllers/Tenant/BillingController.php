<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Plan;
use App\Services\ActivityLogger;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\PaymentService;
use App\Services\PlanLimitService;
use App\Services\SubscriptionService;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    public function index(TenantManager $tenants, PlanLimitService $limits, PaymentGatewayManager $gateways)
    {
        $tenant = $tenants->tenant();
        $subscription = $tenant->activeSubscription ?? $tenant->currentSubscription;
        $plan = $subscription?->plan;
        $usage = $limits->usage($tenant);
        $invoices = $tenant->invoices()->latest()->limit(5)->get();
        $payments = $tenant->payments()->latest()->limit(5)->get();

        $methods = collect($gateways->available())->map(fn ($gateway) => [
            'key' => $gateway->key(),
            'label' => $gateway->label(),
        ])->values();

        return view('tenant.billing.index', compact('tenant', 'subscription', 'plan', 'usage', 'invoices', 'payments', 'methods'));
    }

    public function plans(TenantManager $tenants, PaymentGatewayManager $gateways)
    {
        $tenant = $tenants->tenant();
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $current = $tenant->activeSubscription ?? $tenant->currentSubscription;

        $methods = collect($gateways->available())->map(fn ($gateway) => [
            'key' => $gateway->key(),
            'label' => $gateway->label(),
        ])->values();

        return view('tenant.billing.plans', compact('tenant', 'plans', 'current', 'methods'));
    }

    public function subscribe(Request $request, TenantManager $tenants, SubscriptionService $subscriptions, ActivityLogger $logger)
    {
        $tenant = $tenants->tenant();

        $data = $request->validate([
            'plan_id' => ['required', 'integer', Rule::exists('plans', 'id')->where('is_active', true)],
            'billing_cycle' => ['required', Rule::in(['monthly', 'yearly'])],
            'gateway' => ['required', 'string', Rule::in(array_keys(config('businesshub.gateways')))],
            'coupon' => ['nullable', 'string', 'max:60'],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);
        $coupon = null;

        if (! empty($data['coupon'])) {
            $coupon = Coupon::where('code', $data['coupon'])->first();

            if (! $coupon?->isValid()) {
                return back()->withInput()->with('error', 'That coupon code is invalid or has expired.');
            }
        }

        try {
            $result = $subscriptions->createCheckout($tenant->fresh(), $plan, $data['billing_cycle'], $data['gateway'], $coupon);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $logger->log('billing.checkout', "Checkout started for {$plan->name}", $result['subscription']);

        if (! $result['payment']) {
            return redirect()->route('tenant.billing.index')->with('success', "You are now on the {$plan->name} plan.");
        }

        return redirect()->route('tenant.billing.checkout', $result['payment'])
            ->with('success', 'Your order is ready. Complete payment to activate the plan.');
    }

    public function checkout(Payment $payment, TenantManager $tenants, PaymentGatewayManager $gateways)
    {
        $tenant = $tenants->tenant();
        $this->ensureOwned($payment, $tenant->id);

        if ($payment->status === 'completed') {
            return redirect()->route('tenant.billing.index')->with('success', 'This payment has already been completed.');
        }

        $payment->load(['invoice', 'subscription.plan']);
        $gateway = $gateways->resolve($payment->gateway);

        return view('tenant.billing.checkout', compact('payment', 'gateway'));
    }

    public function start(Payment $payment, TenantManager $tenants, PaymentService $payments)
    {
        $tenant = $tenants->tenant();
        $this->ensureOwned($payment, $tenant->id);

        try {
            $result = $payments->start($payment);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        if (! empty($result['redirect_url'])) {
            return redirect()->away($result['redirect_url']);
        }

        return redirect()->route('tenant.billing.index')->with('success', $result['message'] ?? 'Payment is pending verification.');
    }

    public function paymentReturn(Request $request, Payment $payment, TenantManager $tenants, PaymentService $payments)
    {
        $tenant = $tenants->tenant();
        $this->ensureOwned($payment, $tenant->id);

        $gatewayKey = $request->string('gateway', $payment->gateway)->toString();

        try {
            $result = $payments->handleReturn($gatewayKey, $payment, $request);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('tenant.billing.index')->with('error', 'We could not verify the payment with the gateway. If you were charged, contact support.');
        }

        if (! $result) {
            return redirect()->route('tenant.billing.index')->with('error', 'The payment could not be verified. No plan changes were made.');
        }

        if (($result['status'] ?? null) === 'completed') {
            try {
                $payments->complete($payment, (string) ($result['transaction_id'] ?? ''), $result['payload'] ?? []);
            } catch (\Throwable $e) {
                report($e);

                return redirect()->route('tenant.billing.index')->with('error', 'Payment verification succeeded but activation failed. Contact support with your transaction reference.');
            }

            return redirect()->route('tenant.billing.index')->with('success', 'Payment confirmed. Your subscription is now active.');
        }

        $payments->fail($payment, 'Gateway reported the payment as failed.', $result['payload'] ?? []);

        return redirect()->route('tenant.billing.index')->with('error', 'The payment was not completed. You can try again.');
    }

    public function cancel(TenantManager $tenants, SubscriptionService $subscriptions)
    {
        $subscriptions->cancel($tenants->tenant());

        return back()->with('success', 'Subscription cancellation scheduled. You keep access until the end of your billing period.');
    }

    public function resume(TenantManager $tenants, SubscriptionService $subscriptions)
    {
        $subscriptions->resume($tenants->tenant());

        return back()->with('success', 'Subscription renewal resumed.');
    }

    public function invoices(TenantManager $tenants)
    {
        $invoices = $tenants->tenant()->invoices()->latest()->paginate(15);

        return view('tenant.billing.invoices', compact('invoices'));
    }

    public function invoice(Invoice $invoice, TenantManager $tenants)
    {
        $tenant = $tenants->tenant();
        abort_unless((int) $invoice->tenant_id === (int) $tenant->id, 404);

        $invoice->load(['subscription.plan', 'payments']);

        return view('tenant.billing.invoice', compact('invoice', 'tenant'));
    }

    public function payments(TenantManager $tenants)
    {
        $payments = $tenants->tenant()->payments()->with(['invoice', 'subscription.plan'])->latest()->paginate(15);

        return view('tenant.billing.payments', compact('payments'));
    }

    protected function ensureOwned(Payment $payment, int $tenantId): void
    {
        abort_unless((int) $payment->tenant_id === $tenantId, 404);
    }
}
