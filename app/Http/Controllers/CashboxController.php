<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\SubscriptionRefund;
use App\Models\Expense;
use App\Models\TherapistCommissionPayout;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashboxController extends Controller
{
    public function index()
    {
        // إجمالي المبالغ المحصلة من أقساط الاشتراكات
        $totalPayments = Payment::sum('amount');

        // إجمالي المبالغ المسترجعة
        $totalRefunds = SubscriptionRefund::sum('amount');

        // إجمالي المصروفات
        $totalExpenses = Expense::sum('amount');

        // إجمالي العمولات المصروفة
        $totalCommissionPayouts = TherapistCommissionPayout::sum('amount');

        // إجمالي إيرادات الجلسات الفردية المكتملة
        $individualSessionRevenue = DB::table('appointment_sessions')
            ->whereNull('subscription_id')
            ->where('status', 'completed')
            ->sum(DB::raw('price - discount'));

        // الرصيد الحالي
        $balance = $totalPayments
            + $individualSessionRevenue
            - $totalRefunds
            - $totalExpenses
            - $totalCommissionPayouts;

        // حركات تحصيل أقساط الاشتراكات
        $payments = DB::table('payments as p')
            ->leftJoin('subscription_installments as si', 'si.id', '=', 'p.subscription_installment_id')
            ->selectRaw("
                p.id,
                p.payment_date as date,
                'payment' as type,
                'تحصيل قسط اشتراك' as title,
                CONCAT('اشتراك رقم #', si.subscription_id) as details,
                p.amount
            ");

        // حركات إيرادات الجلسات الفردية المكتملة
        $individualSessions = DB::table('appointment_sessions as aps')
            ->join('appointments as a', 'a.id', '=', 'aps.appointment_id')
            ->join('patients as pt', 'pt.id', '=', 'a.patient_id')
            ->whereNull('aps.subscription_id')
            ->where('aps.status', 'completed')
            ->selectRaw("
                aps.id,
                aps.updated_at as date,
                'individual_session' as type,
                'تحصيل جلسة فردية' as title,
                CONCAT('المريض: ', pt.name, ' - ', aps.session_name) as details,
                (aps.price - aps.discount) as amount
            ");

        // حركات الاسترجاع
        $refunds = DB::table('subscription_refunds as r')
            ->selectRaw("
                r.id,
                r.refund_date as date,
                'refund' as type,
                'استرجاع مبلغ' as title,
                CONCAT('اشتراك رقم #', r.subscription_id) as details,
                r.amount
            ");

        // حركات المصروفات
        $expenses = DB::table('expenses as e')
            ->leftJoin('users as u', 'u.id', '=', 'e.user_id')
            ->selectRaw("
                e.id,
                e.expense_date as date,
                'expense' as type,
                e.title,
                CONCAT('بواسطة: ', COALESCE(u.name, 'غير معروف')) as details,
                e.amount
            ");

        // حركات صرف عمولات الأخصائيين
        $commissionPayouts = DB::table('therapist_commission_payouts as tcp')
            ->join('therapists as t', 't.id', '=', 'tcp.therapist_id')
            ->selectRaw("
                tcp.id,
                tcp.payout_date as date,
                'therapist_commission' as type,
                'صرف عمولات أخصائيين' as title,
                CONCAT('الأخصائي: ', t.name) as details,
                tcp.amount
            ");

        // دمج جميع الحركات
        $transactionsQuery = $payments
            ->unionAll($individualSessions)
            ->unionAll($refunds)
            ->unionAll($expenses)
            ->unionAll($commissionPayouts);

        // ترتيب الحركات وتقسيم الصفحات
        $transactions = DB::query()
            ->fromSub($transactionsQuery, 'transactions')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15);

        // تحويل التاريخ إلى Carbon
        $transactions->getCollection()->transform(function ($transaction) {
            $transaction->date = Carbon::parse($transaction->date);

            return $transaction;
        });

        return view('cashbox.index', compact(
            'totalPayments',
            'individualSessionRevenue',
            'totalRefunds',
            'totalExpenses',
            'totalCommissionPayouts',
            'balance',
            'transactions'
        ));
    }
}
