<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $subscriptions = Subscription::query()
            ->with(['tenant', 'plan'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->whereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('plan'), fn ($q) => $q->where('plan_id', $request->integer('plan')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $plans = Plan::orderBy('sort_order')->get();

        $summary = [
            'active' => Subscription::where('status', 'active')->count(),
            'trialing' => Subscription::where('status', 'trialing')->count(),
            'past_due' => Subscription::where('status', 'past_due')->count(),
            'expired' => Subscription::where('status', 'expired')->count(),
        ];

        return view('admin.subscriptions.index', compact('subscriptions', 'plans', 'summary'));
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['tenant', 'plan', 'invoices', 'payments', 'coupon']);

        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function extend(Request $request, Subscription $subscription, ActivityLogger $logger)
    {
        $data = $request->validate(['days' => ['required', 'integer', 'min:1', 'max:3650']]);

        $base = $subscription->ends_at && $subscription->ends_at->isFuture() ? $subscription->ends_at : now();
        $subscription->update([
            'status' => 'active',
            'ends_at' => $base->copy()->addDays((int) $data['days']),
            'grace_ends_at' => null,
        ]);
        $subscription->tenant?->update(['status' => 'active']);

        $logger->log('platform.subscription.extended', "Subscription #{$subscription->id} extended by {$data['days']} days", $subscription);

        return back()->with('success', 'Subscription extended.');
    }

    public function cancel(Subscription $subscription, ActivityLogger $logger)
    {
        $subscription->update(['auto_renew' => false, 'cancelled_at' => now()]);
        $logger->log('platform.subscription.cancelled', "Subscription #{$subscription->id} cancelled by platform", $subscription);

        return back()->with('success', 'Subscription marked for cancellation at period end.');
    }
}
