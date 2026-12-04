<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionRefund;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Therapist;
use App\Models\TherapistCommissionPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class SubscriptionRefundController extends Controller
{
    public function store(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'decimal:0,2'],
            'refund_date' => ['required', 'date'],
            'reason' => ['nullable', 'string'],
            'idempotency_key' => ['required', 'uuid'],
        ]);

        try {
            DB::transaction(function () use ($subscription, $data) {

                // Shared cash movement lock to serialize refunds with commission payouts.
                Therapist::orderBy('id')->lockForUpdate()->get();

                $lockedSubscription = Subscription::whereKey($subscription->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $existing = SubscriptionRefund::where(
                    'idempotency_key',
                    $data['idempotency_key']
                )
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    if (
                        $existing->subscription_id !== $lockedSubscription->id
                        || $this->toCents($existing->amount) !== $this->toCents($data['amount'])
                        || $existing->refund_date->format('Y-m-d') !== $data['refund_date']
                        || $existing->reason !== ($data['reason'] ?? null)
                    ) {
                        throw ValidationException::withMessages([
                            'amount' => 'مفتاح طلب الاسترجاع مستخدم لبيانات مختلفة.',
                        ]);
                    }

                    return;
                }

                $newRefund = $this->toCents($data['amount']);

                // حساب الرصيد الحالي للخزنة.
                $balance = $this->getCashboxBalance();

                if ($newRefund > $balance) {
                    throw ValidationException::withMessages([
                        'amount' => 'رصيد الخزنة غير كافٍ لإتمام عملية الاسترجاع.',
                    ]);
                }

                // إجمالي التحصيلات الخاصة بالاشتراك.
                $collected = 0;

                foreach (
                    Payment::whereHas('installment', function ($query) use ($lockedSubscription) {
                        $query->where('subscription_id', $lockedSubscription->id);
                    })->get(['amount']) as $payment
                ) {
                    $collected += $this->toCents($payment->amount);
                }

                // إجمالي الاسترجاعات السابقة للاشتراك.
                $previousRefunds = 0;

                foreach (
                    SubscriptionRefund::where(
                        'subscription_id',
                        $lockedSubscription->id
                    )->get(['amount']) as $refund
                ) {
                    $previousRefunds += $this->toCents($refund->amount);
                }

                if ($collected <= 0) {
                    throw ValidationException::withMessages([
                        'amount' => 'لا يمكن تسجيل استرجاع قبل تحصيل أي دفعات.',
                    ]);
                }

                if (($previousRefunds + $newRefund) > $collected) {
                    throw ValidationException::withMessages([
                        'amount' => 'إجمالي الاسترجاعات لا يمكن أن يتجاوز المبالغ المحصلة فعليًا.',
                    ]);
                }

                SubscriptionRefund::create([
                    'subscription_id' => $lockedSubscription->id,
                    'amount' => $data['amount'],
                    'refund_date' => $data['refund_date'],
                    'reason' => $data['reason'] ?? null,
                    'idempotency_key' => $data['idempotency_key'],
                ]);

                $lockedSubscription->update([
                    'status' => 'refunded',
                ]);
            });

        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors(), 'refund')
                ->withInput();

        } catch (QueryException $e) {
            $existing = SubscriptionRefund::where(
                'idempotency_key',
                $data['idempotency_key']
            )->first();

            if (
                !$existing
                || $existing->subscription_id !== $subscription->id
                || $this->toCents($existing->amount) !== $this->toCents($data['amount'])
                || $existing->refund_date->format('Y-m-d') !== $data['refund_date']
                || $existing->reason !== ($data['reason'] ?? null)
            ) {
                throw $e;
            }
        }

        return redirect()
            ->route('subscriptions.show', $subscription)
            ->with('success', 'تم تسجيل الاسترجاع بنجاح، وتغيير حالة الاشتراك إلى مسترجع.');
    }

    private function getCashboxBalance(): int
    {
        $payments = $this->toCents(Payment::sum('amount') ?? 0);

        $refunds = $this->toCents(SubscriptionRefund::sum('amount') ?? 0);

        $expenses = $this->toCents(Expense::sum('amount') ?? 0);

        $commissionPayouts = $this->toCents(TherapistCommissionPayout::sum('amount') ?? 0);

        return $payments - $refunds - $expenses - $commissionPayouts;
    }

    private function toCents(string|int|float $amount): int
    {
        $amount = (string) $amount;

        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            ''
        );

        return ((int) $whole * 100)
            + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    public function destroy(SubscriptionRefund $refund)
    {
        $subscriptionId = $refund->subscription_id;

        DB::transaction(function () use ($refund, $subscriptionId) {

            Subscription::whereKey($subscriptionId)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRefund = SubscriptionRefund::whereKey($refund->id)
                ->where('subscription_id', $subscriptionId)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRefund->delete();

            // لا نعيد الحالة إلى active عند حذف سجل الاسترجاع.
        });

        return redirect()
            ->route('subscriptions.show', $subscriptionId)
            ->with('success', 'تم حذف سجل الاسترجاع بنجاح.');
    }
}
