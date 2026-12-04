<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Tenant;
use App\Services\ActivityLogger;
use App\Services\ReportService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $tenants = Tenant::query()
            ->with(['owner', 'activeSubscription.plan'])
            ->withCount(['users', 'sales'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%"));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('plan'), fn ($q) => $q->whereHas('activeSubscription', fn ($s) => $s->where('plan_id', $request->integer('plan'))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $plans = Plan::orderBy('sort_order')->get();

        return view('admin.tenants.index', compact('tenants', 'plans'));
    }

    public function show(Tenant $tenant, ReportService $reports)
    {
        $tenant->load([
            'owner', 'activeSubscription.plan', 'currentSubscription.plan',
            'users.roles', 'invoices' => fn ($q) => $q->latest()->limit(10),
            'payments' => fn ($q) => $q->latest()->limit(10),
        ]);

        $stats = $reports->summary($tenant);
        $monthly = $reports->monthlyChart($tenant);

        return view('admin.tenants.show', compact('tenant', 'stats', 'monthly'));
    }

    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', [
            'tenant' => $tenant,
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Tenant $tenant, ActivityLogger $logger)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'business_type' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'currency' => ['required', 'string', 'size:3'],
            'timezone' => ['required', 'timezone'],
            'status' => ['required', Rule::in(['trial', 'active', 'suspended', 'expired', 'cancelled'])],
            'suspension_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $tenant->update($data);
        $logger->log('platform.tenant.updated', "Tenant {$tenant->name} updated by platform", $tenant);

        return redirect()->route('admin.tenants.show', $tenant)->with('success', 'Tenant updated.');
    }

    public function suspend(Request $request, Tenant $tenant, ActivityLogger $logger)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);

        $tenant->update([
            'status' => 'suspended',
            'suspended_at' => now(),
            'suspension_reason' => $data['reason'],
        ]);

        $logger->log('platform.tenant.suspended', "Tenant {$tenant->name} suspended: {$data['reason']}", $tenant);

        return back()->with('success', 'Tenant suspended.');
    }

    public function activate(Tenant $tenant, ActivityLogger $logger)
    {
        $tenant->update(['status' => 'active', 'suspended_at' => null, 'suspension_reason' => null]);
        $logger->log('platform.tenant.activated', "Tenant {$tenant->name} activated", $tenant);

        return back()->with('success', 'Tenant activated.');
    }

    public function extend(Request $request, Tenant $tenant, SubscriptionService $subscriptions, ActivityLogger $logger)
    {
        $data = $request->validate(['days' => ['required', 'integer', 'min:1', 'max:3650']]);
        $subscriptions->extend($tenant, (int) $data['days']);

        return back()->with('success', "Subscription extended by {$data['days']} days.");
    }

    public function changePlan(Request $request, Tenant $tenant, SubscriptionService $subscriptions, ActivityLogger $logger)
    {
        $data = $request->validate([
            'plan_id' => ['required', 'integer', Rule::exists('plans', 'id')->where('is_active', true)],
            'billing_cycle' => ['required', Rule::in(['monthly', 'yearly'])],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);
        $subscriptions->changePlan($tenant, $plan, $data['billing_cycle']);

        return back()->with('success', "Plan changed to {$plan->name}.");
    }

    public function workspace(Tenant $tenant)
    {
        session(['admin_tenant_id' => $tenant->id]);

        return redirect()->route('tenant.dashboard')
            ->with('success', "You are viewing {$tenant->name} as platform support. Actions are audit logged.");
    }

    public function exitWorkspace()
    {
        session()->forget('admin_tenant_id');

        return redirect()->route('admin.dashboard')->with('success', 'Returned to platform administration.');
    }
}
