<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\SubscriptionRefund;
use App\Models\TherapistCommissionPayout;
use App\Models\Therapist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExpenseController extends Controller
{
    private const CATEGORIES = [
        'rent',
        'electricity',
        'water',
        'salaries',
        'miscellaneous',
        'products',
    ];

    public function index(Request $request)
    {
        $search = $request->search;

        $expenses = Expense::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('category', $search);
                });
            })
            ->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        $totalExpenses = Expense::sum('amount');

        return view('expenses.index', compact(
            'expenses',
            'search',
            'totalExpenses'
        ));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                Rule::in(self::CATEGORIES),
            ],

            'amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
            ],

            'expense_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $amount = $this->toCents($data['amount']);
        $data['user_id'] = auth()->id();

        DB::transaction(function () use ($data, $amount) {
            Therapist::orderBy('id')->lockForUpdate()->get();

            if ($amount > $this->getCashboxBalance()) {
                throw ValidationException::withMessages([
                    'amount' => 'رصيد الخزنة غير كافٍ لتسجيل هذا المصروف.',
                ]);
            }

            Expense::create($data);
        });

        return redirect()
            ->route('expenses.index')
            ->with('success', 'تم إضافة المصروف بنجاح');
    }

    public function show(Expense $expense)
    {
        $expense->load('user');

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                Rule::in(self::CATEGORIES),
            ],

            'amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
            ],

            'expense_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $newAmount = $this->toCents($data['amount']);

        DB::transaction(function () use ($expense, $data, $newAmount) {
            Therapist::orderBy('id')->lockForUpdate()->get();

            $lockedExpense = Expense::whereKey($expense->id)
                ->lockForUpdate()
                ->firstOrFail();
            $availableBalance = $this->getCashboxBalance()
                + $this->toCents($lockedExpense->amount);

            if ($newAmount > $availableBalance) {
                throw ValidationException::withMessages([
                    'amount' => 'رصيد الخزنة غير كافٍ لتعديل المصروف إلى هذا المبلغ.',
                ]);
            }

            // لا نغير user_id عند تعديل المصروف.
            $lockedExpense->update($data);
        });

        return redirect()
            ->route('expenses.index')
            ->with('success', 'تم تعديل المصروف بنجاح');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'تم حذف المصروف بنجاح');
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
}
