<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionInstallment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with([
            'installment.subscription.patient',
            'installment.subscription.package',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('installment.subscription', function ($q) use ($search) {

                $q->whereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('name', 'like', "%{$search}%");
                });

                $q->orWhereHas('package', function ($packageQuery) use ($search) {
                    $packageQuery->where('name', 'like', "%{$search}%");
                });

            });
        }

        $totalPayments = (clone $query)->sum('amount');

        $payments = $query
            ->latest('payment_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('payments.index', compact(
            'payments',
            'totalPayments'
        ));
    }
    /**
     * عرض صفحة إضافة دفعة.
     */
    public function create()
    {
        return view('payments.create');
    }

    /**
     * إحضار اشتراكات المريض.
     */
    public function subscriptions(Patient $patient)
    {
        $subscriptions = Subscription::where('patient_id', $patient->id)
            ->with('package')
            ->latest()
            ->get()
            ->map(function ($subscription) {
                return [
                    'id' => $subscription->id,
                    'package' => $subscription->package->name,
                    'price' => $subscription->price,
                    'start_date' => $subscription->start_date->format('Y-m-d'),
                    'end_date' => $subscription->end_date->format('Y-m-d'),
                    'status' => $subscription->status,
                ];
            });

        return response()->json($subscriptions);
    }

    /**
     * إحضار الأقساط غير المدفوعة للاشتراك.
     */
    public function installments(Subscription $subscription)
    {
        $installments = $subscription->installments()
            ->whereDoesntHave('payment')
            ->get()
            ->map(function ($installment) {
                return [
                    'id' => $installment->id,
                    'installment_number' => $installment->installment_number,
                    'amount' => $installment->amount,
                    'due_date' => $installment->due_date->format('Y-m-d'),
                ];
            });

        return response()->json($installments);
    }

    /**
     * تسجيل دفعة جديدة.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'subscription_installment_id' => [
                'required',
                'exists:subscription_installments,id',
            ],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data) {

            $installmentRef = SubscriptionInstallment::findOrFail($data['subscription_installment_id']);
            $subscription = Subscription::whereKey($installmentRef->subscription_id)
                ->lockForUpdate()
                ->firstOrFail();

            $installment = SubscriptionInstallment::whereKey(
                $data['subscription_installment_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            // التأكد أن القسط تابع للمريض المختار.
            if ($subscription->status === 'refunded') {
                throw ValidationException::withMessages([
                    'subscription_installment_id' => 'لا يمكن تسجيل دفعة لاشتراك مسترجع.',
                ]);
            }

            if ($subscription->patient_id != $data['patient_id']) {
                throw ValidationException::withMessages([
                    'subscription_installment_id' =>
                        'القسط المحدد لا يتبع المريض المختار.',
                ]);
            }

            // التأكد أن القسط لم يتم دفعه من قبل.
            if ($installment->payment()->exists()) {
                throw ValidationException::withMessages([
                    'subscription_installment_id' =>
                        'هذا القسط تم دفعه بالفعل.',
                ]);
            }

            // تحويل المبالغ إلى قروش للمقارنة الدقيقة.
            $expectedAmount = $this->toCents($installment->amount);
            $enteredAmount = $this->toCents($data['amount']);

            if ($enteredAmount !== $expectedAmount) {
                throw ValidationException::withMessages([
                    'amount' =>
                        'يجب دفع قيمة القسط بالكامل وبالمبلغ المحدد بالضبط.',
                ]);
            }

            Payment::create([
                'subscription_installment_id' => $installment->id,
                'amount' => $installment->amount,
                'payment_date' => $data['payment_date'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('payments.create')
            ->with('success', 'تم تسجيل الدفعة بنجاح.');
    }

    /**
     * تحويل المبلغ إلى قروش للمقارنة بدون أخطاء الكسور.
     */
    private function toCents($amount): int
    {
        $amount = (string) $amount;
        [$pounds, $piasters] = array_pad(explode('.', $amount, 2), 2, '');
        return ((int) $pounds * 100) + (int) str_pad(substr($piasters, 0, 2), 2, '0');
    }
}
