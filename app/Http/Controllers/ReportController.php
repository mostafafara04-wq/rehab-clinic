<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentSession;
use App\Models\Expense;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionRefund;
use App\Models\TherapistCommissionPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'type' => ['nullable', Rule::in(['daily', 'weekly', 'monthly'])],
            'date' => ['nullable', 'date'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'month' => ['nullable', 'date_format:Y-m'],
            'per_page' => ['nullable', Rule::in([10, 25, 50, 100])],
        ]);

        $type = $data['type'] ?? 'daily';

        $perPage = (int) ($data['per_page'] ?? 25);

        /*
        |--------------------------------------------------------------------------
        | تحديد الفترة الزمنية
        |--------------------------------------------------------------------------
        */

        if ($type === 'daily') {

            $date = Carbon::parse($data['date'] ?? today());

            $startDate = $date->copy()->startOfDay();
            $endDate = $date->copy()->endOfDay();

            $periodLabel = $date->format('Y-m-d');

        } elseif ($type === 'weekly') {

            $startDate = Carbon::parse(
                $data['from_date'] ?? now()->startOfWeek(Carbon::MONDAY)->toDateString()
            )->startOfDay();

            $endDate = Carbon::parse(
                $data['to_date'] ?? today()->toDateString()
            )->endOfDay();

            $periodLabel = $startDate->format('Y-m-d')
                . ' إلى '
                . $endDate->format('Y-m-d');

        } else {

            $month = Carbon::createFromFormat(
                'Y-m',
                $data['month'] ?? now()->format('Y-m')
            );

            $startDate = $month->copy()->startOfMonth();
            $endDate = $month->copy()->endOfMonth();

            $periodLabel = $month->format('Y-m');

        }


        /*
        |--------------------------------------------------------------------------
        | إجماليات التحصيل والاسترجاعات والمصروفات
        |--------------------------------------------------------------------------
        */

        $totalPayments = Payment::whereBetween(
            'payment_date',
            [$startDate, $endDate]
        )->sum('amount');


        $totalRefunds = SubscriptionRefund::whereBetween(
            'refund_date',
            [$startDate->toDateString(), $endDate->toDateString()]
        )->sum('amount');


        $totalExpenses = Expense::whereBetween(
            'expense_date',
            [$startDate->toDateString(), $endDate->toDateString()]
        )->sum('amount');


        $totalCommissionPayouts = TherapistCommissionPayout::whereDate(
            'payout_date',
            '>=',
            $startDate->toDateString()
        )
            ->whereDate(
                'payout_date',
                '<=',
                $endDate->toDateString()
            )
            ->sum('amount');


        $totalExpensesWithCommissions = $totalExpenses + $totalCommissionPayouts;

        $netMovement = $totalPayments - $totalRefunds - $totalExpensesWithCommissions;


        /*
        |--------------------------------------------------------------------------
        | إحصائيات المواعيد
        |--------------------------------------------------------------------------
        */

        $appointmentsQuery = Appointment::whereBetween(
            'appointment_date',
            [$startDate->toDateString(), $endDate->toDateString()]
        );


        $appointmentsCount = (clone $appointmentsQuery)->count();


        $completedAppointments = (clone $appointmentsQuery)
            ->where('status', 'completed')
            ->count();


        $cancelledAppointments = (clone $appointmentsQuery)
            ->where('status', 'cancelled')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | عدد الجلسات المنفذة
        |--------------------------------------------------------------------------
        */

        $completedSessions = AppointmentSession::where('status', 'completed')
            ->whereHas('appointment', function ($query) use ($startDate, $endDate) {

                $query->whereBetween('appointment_date', [
                    $startDate->toDateString(),
                    $endDate->toDateString(),
                ]);

            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | إحصائيات إضافية للتقرير الشهري
        |--------------------------------------------------------------------------
        */

        $newPatients = 0;
        $newSubscriptions = 0;
        $newSubscriptionsValue = 0;

        if ($type === 'monthly') {

            $newPatients = Patient::whereBetween('created_at', [
                $startDate,
                $endDate,
            ])->count();


            $newSubscriptionsQuery = Subscription::whereBetween(
                'created_at',
                [$startDate, $endDate]
            );


            $newSubscriptions = (clone $newSubscriptionsQuery)->count();


            $newSubscriptionsValue = (clone $newSubscriptionsQuery)
                ->sum('price');

        }


        /*
        |--------------------------------------------------------------------------
        | حركات التحصيل
        |--------------------------------------------------------------------------
        */

        $payments = DB::table('payments as p')
            ->leftJoin(
                'subscription_installments as si',
                'si.id',
                '=',
                'p.subscription_installment_id'
            )
            ->whereBetween('p.payment_date', [$startDate, $endDate])
            ->selectRaw("
                p.id,
                p.payment_date as date,
                'payment' as type,
                'تحصيل قسط اشتراك' as title,
                CONCAT('اشتراك رقم #', si.subscription_id) as details,
                p.amount
            ");


        /*
        |--------------------------------------------------------------------------
        | حركات الاسترجاع
        |--------------------------------------------------------------------------
        */

        $refunds = DB::table('subscription_refunds as r')
            ->whereBetween('r.refund_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->selectRaw("
                r.id,
                r.refund_date as date,
                'refund' as type,
                'استرجاع مبلغ' as title,
                CONCAT('اشتراك رقم #', r.subscription_id) as details,
                r.amount
            ");


        /*
        |--------------------------------------------------------------------------
        | حركات المصروفات
        |--------------------------------------------------------------------------
        */

        $expenses = DB::table('expenses as e')
            ->leftJoin('users as u', 'u.id', '=', 'e.user_id')
            ->whereBetween('e.expense_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->selectRaw("
                e.id,
                e.expense_date as date,
                'expense' as type,
                e.title,
                CONCAT('بواسطة: ', COALESCE(u.name, 'غير معروف')) as details,
                e.amount
            ");


        /*
        |--------------------------------------------------------------------------
        | حركات صرف عمولات الأخصائيين
        |--------------------------------------------------------------------------
        */

        $commissionPayouts = DB::table('therapist_commission_payouts as tcp')
            ->join('therapists as t', 't.id', '=', 'tcp.therapist_id')
            ->whereDate('tcp.payout_date', '>=', $startDate->toDateString())
            ->whereDate('tcp.payout_date', '<=', $endDate->toDateString())
            ->selectRaw("
                tcp.id,
                tcp.payout_date as date,
                'therapist_commission' as type,
                'صرف عمولات أخصائيين' as title,
                CONCAT('الأخصائي: ', t.name) as details,
                tcp.amount
            ");


        /*
        |--------------------------------------------------------------------------
        | دمج كل الحركات
        |--------------------------------------------------------------------------
        */

        $transactionsQuery = $payments
            ->unionAll($refunds)
            ->unionAll($expenses)
            ->unionAll($commissionPayouts);


        /*
        |--------------------------------------------------------------------------
        | Pagination من قاعدة البيانات
        |--------------------------------------------------------------------------
        */

        $transactions = DB::query()
            ->fromSub($transactionsQuery, 'transactions')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();


        $transactions->getCollection()->transform(function ($transaction) {

            $transaction->date = Carbon::parse($transaction->date);

            return $transaction;

        });


        return view('reports.index', compact(
            'type',
            'perPage',
            'periodLabel',
            'startDate',
            'endDate',
            'totalPayments',
            'totalRefunds',
            'totalExpenses',
            'totalCommissionPayouts',
            'totalExpensesWithCommissions',
            'netMovement',
            'appointmentsCount',
            'completedAppointments',
            'cancelledAppointments',
            'completedSessions',
            'newPatients',
            'newSubscriptions',
            'newSubscriptionsValue',
            'transactions'
        ));
    }
}
