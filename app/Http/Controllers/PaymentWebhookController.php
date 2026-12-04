<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, string $gateway, PaymentService $payments)
    {
        try {
            $payment = $payments->handleWebhook($gateway, $request);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['error' => 'Webhook processing failed.'], 400);
        }

        if (! $payment) {
            return response()->json(['error' => 'Unverified or unknown webhook.'], 400);
        }

        return response()->json(['received' => true, 'status' => $payment->status]);
    }
}
