<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Patient;
use App\Models\Subscription;
use App\Models\SubscriptionInstallment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $subscriptions = Subscription::query()
            ->with([
                'patient',
                'package'
            ])
            ->when($search, function ($query) use ($search) {
                $query->whereHas(
                    'patient',
                    fn($q) => $q->where('name', 'like', "%{$search}%")
                )
                    ->orWhereHas(
                        'package',
                        fn($q) => $q->where('name', 'like', "%{$search}%")
                    );
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'subscriptions.index',
            compact('subscriptions', 'search')
        );
    }

    public function create()
    {
        return view('subscriptions.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateSubscription($request);

        DB::transaction(function () use ($data) {

            $subscription = Subscription::create(
                collect($data)->except('installments')->all()
            );

            // إنشاء الأقساط
            foreach ($data['installments'] as $index => $installment) {

                SubscriptionInstallment::create([
                    'subscription_id' => $subscription->id,
                    'installment_number' => $index + 1,
                    'amount' => $installment['amount'],
                    'due_date' => $installment['due_date'],
                ]);
            }

            // ربط أنواع الجلسات بالاشتراك
            $package = Package::with('sessionTypes')
                ->findOrFail($subscription->package_id);

            $syncData = [];

            foreach ($package->sessionTypes as $sessionType) {

                $quantity = $sessionType->pivot->quantity;

                $syncData[$sessionType->id] = [
                    'total_quantity' => $quantity,
                    'used_quantity' => 0,
                    'remaining_quantity' => $quantity,
                ];
            }

            $subscription->sessionTypes()->sync($syncData);
        });

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'تم إنشاء الاشتراك بنجاح');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load([
            'patient',
            'package',
            'sessionTypes',
            'freezes',
            'refunds',
            'installments'
        ]);

        return view(
            'subscriptions.show',
            compact('subscription')
        );
    }

    public function edit(Subscription $subscription)
    {
        $subscription->load('installments');

        return view(
            'subscriptions.edit',
            compact('subscription')
        );
    }

    public function update(
        Request $request,
        Subscription $subscription
    ) {
        $data = $request->validate([
            'start_date' => [
                'required',
                'date'
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date'
            ],

            'freeze_days_allowed' => [
                'required',
                'integer',
                'min:0'
            ],

            'status' => [
                'required',
                Rule::in(['active', 'frozen', 'completed', 'cancelled', 'refunded']),
            ],

            'notes' => [
                'nullable',
                'string'
            ]
        ]);

        if ($subscription->status === 'refunded' && $data['status'] !== 'refunded') {
            throw ValidationException::withMessages([
                'status' => 'لا يمكن تغيير حالة اشتراك مسترجع.',
            ]);
        }

        // تعديل بيانات الاشتراك فقط دون المساس بالأقساط
        $subscription->update($data);

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'تم تعديل الاشتراك');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'تم حذف الاشتراك');
    }

    /**
     * التحقق من بيانات إنشاء الاشتراك والأقساط
     */
    private function validateSubscription(Request $request): array
    {
        $rules = [
            'patient_id' => [
                'required',
                'exists:patients,id'
            ],

            'package_id' => [
                'required',
                'exists:packages,id'
            ],

            'price' => [
                'required',
                'numeric',
                'min:0.01'
            ],

            'start_date' => [
                'required',
                'date'
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date'
            ],

            'installments_count' => [
                'required',
                'integer',
                'min:1'
            ],

            'installments' => [
                'required',
                'array',
                'min:1',
                'size:' . $request->input('installments_count')
            ],

            'installments.*.amount' => [
                'required',
                'numeric',
                'min:0.01'
            ],

            'installments.*.due_date' => [
                'required',
                'date'
            ],

            'freeze_days_allowed' => [
                'required',
                'integer',
                'min:0'
            ],

            'status' => [
                'required'
            ],

            'notes' => [
                'nullable',
                'string'
            ]
        ];

        $data = $request->validate($rules);

        // التأكد أن مجموع الأقساط يساوي قيمة الاشتراك
        $installmentsTotal = 0;

        foreach ($data['installments'] as $installment) {
            $installmentsTotal += (int) round(
                (float) $installment['amount'] * 100
            );
        }

        $subscriptionPrice = (int) round(
            (float) $data['price'] * 100
        );

        if ($installmentsTotal !== $subscriptionPrice) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'installments' => 'مجموع مبالغ الأقساط يجب أن يساوي قيمة الاشتراك بالكامل.'
            ]);
        }

        return $data;
    }
}
