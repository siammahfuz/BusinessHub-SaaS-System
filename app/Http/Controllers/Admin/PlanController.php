<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount(['subscriptions as active_count' => fn ($q) => $q->whereIn('status', ['active', 'trialing'])])
            ->orderBy('sort_order')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.form', ['plan' => null]);
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $plan = Plan::create($this->validated($request));
        $logger->log('platform.plan.created', "Plan {$plan->name} created", $plan);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan, ActivityLogger $logger)
    {
        $plan->update($this->validated($request, $plan->id));
        $logger->log('platform.plan.updated', "Plan {$plan->name} updated", $plan);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan, ActivityLogger $logger)
    {
        if ($plan->subscriptions()->exists()) {
            return back()->with('error', 'Plans with subscription history cannot be deleted. Deactivate the plan instead.');
        }

        $logger->log('platform.plan.deleted', "Plan {$plan->name} deleted", $plan);
        $plan->delete();

        return back()->with('success', 'Plan deleted.');
    }

    protected function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('plans', 'slug')->ignore($ignoreId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'trial_days' => ['required', 'integer', 'min:0', 'max:365'],
            'max_employees' => ['nullable', 'integer', 'min:1'],
            'max_products' => ['nullable', 'integer', 'min:1'],
            'max_customers' => ['nullable', 'integer', 'min:1'],
            'max_warehouses' => ['nullable', 'integer', 'min:1'],
            'storage_limit_mb' => ['nullable', 'integer', 'min:10'],
            'support_level' => ['required', 'string', 'max:40'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'features_text' => ['nullable', 'string', 'max:4000'],
        ]);

        $data['features'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['features_text'] ?? '')))
            ->map(fn ($line) => trim($line))->filter()->values()->all();
        unset($data['features_text']);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_popular'] = $request->boolean('is_popular');

        return $data;
    }
}
