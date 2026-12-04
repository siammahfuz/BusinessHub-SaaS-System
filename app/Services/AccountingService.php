<?php

namespace App\Services;

use App\Models\CashRegister;
use App\Models\CashTransaction;
use App\Models\Expense;
use App\Models\FinancialTransaction;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\Tenant;

class AccountingService
{
    public function recordSale(Sale $sale): void
    {
        $this->record($sale->tenant_id, 'sale', 'Sales', (float) $sale->total, $sale->sale_date->toDateString(), $sale, $sale->invoice_no);
    }

    public function recordSalePayment(SalePayment $payment): void
    {
        $this->record($payment->tenant_id, 'payment_received', 'Customer payment', (float) $payment->amount, $payment->paid_at->toDateString(), $payment, 'Payment for sale #'.$payment->sale_id, $payment->method);

        if (in_array($payment->method, ['cash'], true)) {
            $this->adjustCashRegister($payment->tenant_id, (float) $payment->amount, 'in', $payment, 'Sale payment');
        }
    }

    public function recordPurchase(Purchase $purchase): void
    {
        $this->record($purchase->tenant_id, 'purchase', 'Purchases', (float) $purchase->total, $purchase->purchase_date->toDateString(), $purchase, $purchase->reference_no);
    }

    public function recordPurchasePayment(PurchasePayment $payment): void
    {
        $this->record($payment->tenant_id, 'payment_made', 'Supplier payment', (float) $payment->amount, $payment->paid_at->toDateString(), $payment, 'Payment for purchase #'.$payment->purchase_id, $payment->method);

        if (in_array($payment->method, ['cash'], true)) {
            $this->adjustCashRegister($payment->tenant_id, (float) $payment->amount, 'out', $payment, 'Supplier payment');
        }
    }

    public function recordExpense(Expense $expense): void
    {
        $this->record($expense->tenant_id, 'expense', $expense->category?->name ?? 'Expense', (float) $expense->amount, $expense->expense_date->toDateString(), $expense, $expense->note ?? 'Expense', $expense->payment_method);

        if (in_array($expense->payment_method, ['cash'], true)) {
            $this->adjustCashRegister($expense->tenant_id, (float) $expense->amount, 'out', $expense, 'Expense payment');
        }
    }

    protected function record(int $tenantId, string $type, ?string $category, float $amount, string $date, ?object $reference, ?string $description, ?string $method = 'cash'): void
    {
        FinancialTransaction::create([
            'tenant_id' => $tenantId,
            'user_id' => auth()->id(),
            'type' => $type,
            'category' => $category,
            'amount' => $amount,
            'payment_method' => $method,
            'reference_type' => $reference ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'description' => $description,
            'transaction_date' => $date,
        ]);
    }

    protected function adjustCashRegister(int $tenantId, float $amount, string $direction, ?object $reference, string $description): void
    {
        $register = CashRegister::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenantId)
            ->where('status', true)
            ->orderBy('id')
            ->first();

        if (! $register) {
            return;
        }

        $register->increment('current_balance', $direction === 'in' ? $amount : -$amount);

        CashTransaction::create([
            'tenant_id' => $tenantId,
            'cash_register_id' => $register->id,
            'user_id' => auth()->id(),
            'type' => $direction,
            'amount' => $amount,
            'reference_type' => $reference ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'description' => $description,
            'transaction_date' => now(),
        ]);
    }

    public function summary(Tenant $tenant, string $from, string $to): array
    {
        $sales = (float) Sale::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->whereBetween('sale_date', [$from, $to])->sum('total');
        $purchases = (float) Purchase::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->whereBetween('purchase_date', [$from, $to])->sum('total');
        $expenses = (float) Expense::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->whereBetween('expense_date', [$from, $to])->sum('amount');
        $cogs = (float) SaleItem::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->whereHas('sale', fn ($q) => $q->whereBetween('sale_date', [$from, $to]))
            ->sum(\DB::raw('quantity * unit_cost'));

        $cashIn = (float) FinancialTransaction::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)
            ->whereBetween('transaction_date', [$from, $to])->whereIn('type', ['payment_received'])->sum('amount');
        $cashOut = (float) FinancialTransaction::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)
            ->whereBetween('transaction_date', [$from, $to])->whereIn('type', ['payment_made', 'expense'])->sum('amount');

        return [
            'income' => round($sales, 2),
            'purchases' => round($purchases, 2),
            'expenses' => round($expenses, 2),
            'cogs' => round($cogs, 2),
            'gross_profit' => round($sales - $cogs, 2),
            'net_profit' => round($sales - $cogs - $expenses, 2),
            'cash_in' => round($cashIn, 2),
            'cash_out' => round($cashOut, 2),
            'net_cash' => round($cashIn - $cashOut, 2),
        ];
    }
}
