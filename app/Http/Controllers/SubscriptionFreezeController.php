<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionFreeze;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SubscriptionFreezeController extends Controller
{
 

    public function store(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $subscription) {

            $subscription = Subscription::whereKey($subscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            // منع تجميد الاشتراكات غير القابلة للتجميد
            if (
                in_array($subscription->status, [
                    'cancelled',
                    'completed',
                    'refunded',
                ])
            ) {
                throw ValidationException::withMessages([
                    'start_date' => 'لا يمكن تجميد اشتراك ملغي أو مكتمل أو مسترجع.',
                ]);
            }

            $startDate = Carbon::parse($data['start_date'])->startOfDay();
            $endDate = Carbon::parse($data['end_date'])->startOfDay();

            // حساب الأيام شامل البداية والنهاية
            $days = (int) $startDate->diffInDays($endDate) + 1;

            // منع تداخل فترات التجميد
            $overlapping = $subscription->freezes()
                ->whereDate('start_date', '<=', $endDate->toDateString())
                ->whereDate('end_date', '>=', $startDate->toDateString())
                ->exists();

            if ($overlapping) {
                throw ValidationException::withMessages([
                    'start_date' => 'فترة التجميد تتداخل مع فترة تجميد مسجلة بالفعل.',
                ]);
            }

            // التحقق من الأيام المتبقية
            if ($days > $subscription->freeze_days_allowed) {
                throw ValidationException::withMessages([
                    'start_date' => 'عدد أيام التجميد المتبقية لا يكفي.',
                ]);
            }

            // تسجيل التجميد
            SubscriptionFreeze::create([
                'subscription_id' => $subscription->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'days' => $days,
                'notes' => $data['notes'] ?? null,
            ]);

            // خصم أيام التجميد من الرصيد
            $subscription->decrement('freeze_days_allowed', $days);

            // تغيير الحالة إذا كان التجميد بدأ بالفعل
            $today = today();

            if ($startDate->lte($today) && $endDate->gte($today)) {
                $subscription->update([
                    'status' => 'frozen',
                ]);
            }
        });

        return redirect()
            ->route('subscriptions.show', $subscription)
            ->with('success', 'تم إضافة التجميد وخصم أيامه بنجاح.');
    }

    public function destroy(SubscriptionFreeze $freeze)
    {
        $subscription = DB::transaction(function () use ($freeze) {

            $subscription = Subscription::whereKey($freeze->subscription_id)
                ->lockForUpdate()
                ->firstOrFail();

            $freeze = SubscriptionFreeze::whereKey($freeze->id)
                ->lockForUpdate()
                ->firstOrFail();

            // إعادة الأيام إلى الرصيد
            $subscription->increment('freeze_days_allowed', $freeze->days);

            // حذف سجل التجميد
            $freeze->delete();

            // التأكد من وجود تجميد ساري حاليًا
            $hasActiveFreeze = $subscription->freezes()
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->exists();

            if (
                $subscription->status === 'frozen'
                && !$hasActiveFreeze
            ) {
                $subscription->update([
                    'status' => 'active',
                ]);
            }

            return $subscription;
        });

        return redirect()
            ->route('subscriptions.show', $subscription)
            ->with('success', 'تم حذف التجميد وإرجاع أيامه إلى الرصيد.');
    }
}
