<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::withCount('usages')->latest()->paginate(15);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.form', ['coupon' => null]);
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $coupon = Coupon::create($this->validated($request));
        $logger->log('platform.coupon.created', "Coupon {$coupon->code} created", $coupon);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon, ActivityLogger $logger)
    {
        $coupon->update($this->validated($request, $coupon->id));
        $logger->log('platform.coupon.updated', "Coupon {$coupon->code} updated", $coupon);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon, ActivityLogger $logger)
    {
        if ($coupon->usages()->exists()) {
            return back()->with('error', 'Coupons that have been used cannot be deleted. Deactivate them instead.');
        }

        $logger->log('platform.coupon.deleted', "Coupon {$coupon->code} deleted", $coupon);
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    protected function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('coupons', 'code')->ignore($ignoreId)],
            'name' => ['nullable', 'string', 'max:120'],
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
        ]);

        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
