<?php

namespace App\Http\Controllers;

use App\Models\AppointmentSession;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\SubscriptionRefund;
use App\Models\Therapist;
use App\Models\TherapistCommissionPayout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TherapistCommissionController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'therapist_id' => ['nullable', 'exists:therapists,id'],
        ]);

        $therapists = Therapist::orderBy('name')->get();

        $therapist = isset($data['therapist_id'])
            ? Therapist::findOrFail($data['therapist_id'])
            : null;

        $sessions = collect();
        $payouts = collect();
        $sessionCount = 0;
        $dueAmount = 0;
        $paidAmount = 0;

        if ($therapist) {

            $baseQuery = DB::table('appointment_session_therapist as ast')
                ->join(
                    'appointment_sessions as aps',
                    'aps.id',
                    '=',
                    'ast.appointment_session_id'
                )
                ->where('ast.therapist_id', $therapist->id)
                ->where('aps.status', 'completed');

            $sessionCount = (clone $baseQuery)->count();

            $dueAmount = $this->toCents(
                (clone $baseQuery)
                    ->whereNull('ast.commission_payout_id')
                    ->sum('ast.commission_amount') ?? 0
            );

            $paidAmount = $this->toCents(
                (clone $baseQuery)
                    ->whereNotNull('ast.commission_payout_id')
                    ->sum('ast.commission_amount') ?? 0
            );

            $dueAmount = $this->fromCents($dueAmount);
            $paidAmount = $this->fromCents($paidAmount);

            $sessions = $this->sessionsForTherapist($therapist->id)
                ->whereIn('id', function ($query) use ($therapist) {
                    $query->select('appointment_session_id')
                        ->from('appointment_session_therapist')
                        ->where('therapist_id', $therapist->id)
                        ->whereNull('commission_payout_id');
                })
                ->with([
                    'appointment.patient',
                    'sessionType',
                ])
                ->orderByDesc('appointment_id')
                ->orderByDesc('id')
                ->paginate(20, ['*'], 'sessions_page')
                ->withQueryString();

            $this->attachCommissionData($sessions, $therapist->id);

            $payouts = TherapistCommissionPayout::query()
                ->where('therapist_id', $therapist->id)
                ->latest('payout_date')
                ->latest('id')
                ->paginate(10, ['*'], 'payouts_page')
                ->withQueryString();

            foreach ($payouts as $payout) {

                $payoutSessions = $this->sessionsForTherapist(
                    $therapist->id,
                    $payout->id
                )
                    ->with([
                        'appointment.patient',
                        'sessionType',
                    ])
                    ->orderBy('appointment_id')
                    ->orderBy('id')
                    ->paginate(
                        10,
                        ['*'],
                        'payout_sessions_' . $payout->id
                    )
                    ->withQueryString();

                $this->attachCommissionData(
                    $payoutSessions,
                    $therapist->id
                );

                $payout->setRelation('sessions', $payoutSessions);
            }
        }

        return view('therapist-commissions.index', compact(
            'therapists',
            'therapist',
            'sessions',
            'payouts',
            'sessionCount',
            'dueAmount',
            'paidAmount'
        ));
    }

    public function store(Request $request, Therapist $therapist)
    {
        $data = $request->validate([
            'payout_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        try {

            DB::transaction(function () use ($therapist, $data) {

                $lockedTherapists = Therapist::orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $lockedTherapist = $lockedTherapists->firstWhere(
                    'id',
                    $therapist->id
                );

                if (!$lockedTherapist) {
                    throw ValidationException::withMessages([
                        'therapist_id' => 'الأخصائي غير موجود.',
                    ]);
                }

                // جلب سجلات عمولات هذا الأخصائي غير المصروفة.
                $commissionRows = DB::table('appointment_session_therapist as ast')
                    ->join(
                        'appointment_sessions as aps',
                        'aps.id',
                        '=',
                        'ast.appointment_session_id'
                    )
                    ->where('ast.therapist_id', $therapist->id)
                    ->where('aps.status', 'completed')
                    ->whereNull('ast.commission_payout_id')
                    ->select([
                        'ast.appointment_session_id',
                        'ast.commission_amount',
                    ])
                    ->orderBy('ast.appointment_session_id')
                    ->lockForUpdate()
                    ->get();

                $amountCents = $commissionRows->sum(
                    fn($row) => $this->toCents(
                        $row->commission_amount
                    )
                );

                if ($commissionRows->isEmpty() || $amountCents <= 0) {
                    throw ValidationException::withMessages([
                        'payout' => 'لا توجد عمولات مستحقة للصرف.',
                    ]);
                }

                $balanceCents = $this->toCents(
                    Payment::sum('amount') ?? 0
                )
                    - $this->toCents(
                        SubscriptionRefund::sum('amount') ?? 0
                    )
                    - $this->toCents(
                        Expense::sum('amount') ?? 0
                    )
                    - $this->toCents(
                        TherapistCommissionPayout::sum('amount') ?? 0
                    );

                if ($amountCents > $balanceCents) {
                    throw ValidationException::withMessages([
                        'payout' => 'رصيد الخزنة غير كافٍ لصرف هذه العمولات.',
                    ]);
                }

                $payout = TherapistCommissionPayout::create([
                    'therapist_id' => $lockedTherapist->id,
                    'amount' => $this->fromCents($amountCents),
                    'payout_date' => $data['payout_date'],
                    'notes' => $data['notes'] ?? null,
                ]);

                $sessionIds = $commissionRows
                    ->pluck('appointment_session_id')
                    ->unique()
                    ->values()
                    ->all();

                DB::table('appointment_session_therapist')
                    ->where('therapist_id', $therapist->id)
                    ->whereIn('appointment_session_id', $sessionIds)
                    ->whereNull('commission_payout_id')
                    ->update([
                        'commission_payout_id' => $payout->id,
                        'updated_at' => now(),
                    ]);
            });

        } catch (ValidationException $exception) {

            return back()
                ->withErrors($exception->errors())
                ->withInput();
        }

        return redirect()
            ->route('therapist-commissions.index', [
                'therapist_id' => $therapist->id,
            ])
            ->with('success', 'تم صرف العمولات المستحقة بنجاح.');
    }

    private function sessionsForTherapist(
        int $therapistId,
        ?int $payoutId = null
    ): Builder {

        return AppointmentSession::query()
            ->where('status', 'completed')
            ->whereIn('id', function ($query) use ($therapistId, $payoutId) {
                $query->select('appointment_session_id')
                    ->from('appointment_session_therapist')
                    ->where('therapist_id', $therapistId);

                if ($payoutId !== null) {
                    $query->where('commission_payout_id', $payoutId);
                }
            });
    }

    /**
     * إظهار عمولة الأخصائي المحدد داخل بيانات الجلسة.
     */
    private function attachCommissionData($sessions, int $therapistId): void
    {
        if ($sessions->isEmpty()) {
            return;
        }

        $sessionIds = $sessions->pluck('id')->all();

        $commissionRows = DB::table('appointment_session_therapist')
            ->where('therapist_id', $therapistId)
            ->whereIn('appointment_session_id', $sessionIds)
            ->get()
            ->keyBy('appointment_session_id');

        foreach ($sessions as $session) {

            $commission = $commissionRows->get($session->id);

            if (!$commission) {
                continue;
            }

            // الاحتفاظ بأسماء الخصائص المستخدمة في العرض الحالي.
            $session->setAttribute(
                'commission_percentage',
                $commission->commission_percentage
            );

            $session->setAttribute(
                'commission_amount',
                $commission->commission_amount
            );

            $session->setAttribute(
                'commission_payout_id',
                $commission->commission_payout_id
            );
        }
    }

    private function toCents(string|int|float $amount): int
    {
        [$whole, $fraction] = array_pad(
            explode('.', (string) $amount, 2),
            2,
            ''
        );

        return ((int) $whole * 100)
            + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    private function fromCents(int $amount): string
    {
        return intdiv($amount, 100)
            . '.'
            . str_pad(
                (string) ($amount % 100),
                2,
                '0',
                STR_PAD_LEFT
            );
    }
}
