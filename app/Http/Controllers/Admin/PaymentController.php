<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\ActivityLogger;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::query()
            ->with(['tenant', 'subscription.plan', 'invoice'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('gateway_reference', 'like', "%{$search}%")
                    ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('gateway'), fn ($q) => $q->where('gateway', $request->string('gateway')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'completed' => (float) Payment::where('status', 'completed')->sum('amount'),
            'pending' => (float) Payment::where('status', 'pending')->sum('amount'),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'failed' => Payment::whereIn('status', ['failed', 'rejected'])->count(),
        ];

        $gateways = array_keys(config('businesshub.gateways'));

        return view('admin.payments.index', compact('payments', 'summary', 'gateways'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['tenant', 'subscription.plan', 'invoice', 'approver']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Payment $payment, PaymentService $payments, ActivityLogger $logger)
    {
        try {
            $payments->approveManual($payment, auth()->user());
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        $logger->log('platform.payment.approved', "Payment #{$payment->id} approved", $payment);

        return back()->with('success', 'Payment approved and subscription activated.');
    }

    public function reject(Request $request, Payment $payment, PaymentService $payments, ActivityLogger $logger)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);

        try {
            $payments->rejectManual($payment, auth()->user(), $data['reason']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        $logger->log('platform.payment.rejected', "Payment #{$payment->id} rejected", $payment);

        return back()->with('success', 'Payment rejected.');
    }

    public function refund(Payment $payment, ActivityLogger $logger)
    {
        if ($payment->status !== 'completed') {
            return back()->with('error', 'Only completed payments can be marked as refunded.');
        }

        $payment->update(['status' => 'refunded']);
        $logger->log('platform.payment.refunded', "Payment #{$payment->id} marked as refunded", $payment);

        return back()->with('success', 'Payment marked as refunded. Process the actual refund in your gateway dashboard.');
    }
}
