<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentSession;
use App\Models\Patient;
use App\Models\Product;
use App\Models\SessionType;
use App\Models\Subscription;
use App\Models\Therapist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'sessions'])
            ->whereDate('appointment_date', today())
            ->orderBy('start_time')
            ->paginate(15);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        $sessionTypes = SessionType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $therapists = Therapist::where('is_active', true)
            ->orderBy('name')
            ->get();

        $subscriptions = Subscription::with([
            'patient',
            'package',
            'sessionTypes',
        ])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('appointments.create', compact(
            'patients',
            'sessionTypes',
            'therapists',
            'subscriptions'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateAppointment($request);

        $appointment = DB::transaction(function () use ($data) {
            $patient = Patient::findOrFail($data['patient_id']);

            $appointment = Appointment::create([
                'patient_id' => $patient->id,
                'appointment_date' => $data['appointment_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['start_time'],
                'status' => 'scheduled',
                'notes' => $data['notes'] ?? null,
            ]);

            $this->createAppointmentSessions($appointment, $data);

            $this->updateAppointmentTotals(
                $appointment,
                $this->toCents($data['discount'] ?? '0')
            );

            return $appointment;
        });

        return redirect()
            ->route('appointments.index', $appointment)
            ->with('success', 'تم إنشاء الموعد بنجاح.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load([
            'patient',
            'sessions.sessionType',
            'sessions.subscription',
            'sessions.therapists',
        ]);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        abort_unless($appointment->status === 'scheduled', 403);

        $appointment->load([
            'patient',
            'sessions.sessionType',
            'sessions.subscription',
            'sessions.therapists',
        ]);

        $patients = Patient::orderBy('name')->get();

        $sessionTypes = SessionType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $therapists = Therapist::where('is_active', true)
            ->orderBy('name')
            ->get();

        $subscriptions = Subscription::with([
            'patient',
            'package',
            'sessionTypes',
        ])
            ->where('status', 'active')
            ->latest()
            ->get();

        /*
         * استرجاع ترتيب الأخصائيين من جدول الربط حسب ID.
         * لأن ترتيب اختيار الأخصائيين مهم في تقسيم الوقت.
         */
        $existingSessions = $appointment->sessions->map(function ($session) {

            $therapistIds = DB::table('appointment_session_therapist')
                ->where('appointment_session_id', $session->id)
                ->orderBy('id')
                ->pluck('therapist_id')
                ->values();

            return [
                'source' => $session->subscription_id
                    ? 'subscription'
                    : 'individual',

                'subscription_id' => $session->subscription_id,

                'session_type_id' => $session->session_type_id,

                'therapist_ids' => $therapistIds,
            ];
        })->values();

        return view('appointments.edit', compact(
            'appointment',
            'patients',
            'sessionTypes',
            'therapists',
            'subscriptions',
            'existingSessions'
        ));
    }

    public function update(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->status === 'scheduled', 403);

        $data = $this->validateAppointment($request);

        DB::transaction(function () use ($appointment, $data) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($appointment->status === 'scheduled', 403);

            if ($appointment->sessions()->where('is_deducted', true)->exists()) {
                throw ValidationException::withMessages([
                    'appointment' => 'لا يمكن تعديل موعد تم خصم جلساته.',
                ]);
            }

            // حذف الجلسات القديمة وارتباطاتها.
            $appointment->sessions()->delete();

            $appointment->update([
                'patient_id' => $data['patient_id'],
                'appointment_date' => $data['appointment_date'],
                'start_time' => $data['start_time'],
                'notes' => $data['notes'] ?? null,
            ]);

            // إنشاء الجلسات من جديد وحساب أوقات الأخصائيين.
            $this->createAppointmentSessions($appointment, $data);

            $this->updateAppointmentTotals(
                $appointment,
                $this->toCents($data['discount'] ?? '0')
            );
        });

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'تم تعديل الموعد بنجاح.');
    }

    /**
     * تنفيذ جميع جلسات الموعد.
     */
    public function complete(Appointment $appointment)
    {
        DB::transaction(function () use ($appointment) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'appointment' => 'هذا الموعد ليس في حالة تسمح بالتنفيذ.',
                ]);
            }

            $appointmentStart = Carbon::parse(
                $appointment->appointment_date->format('Y-m-d') . ' ' .
                $appointment->start_time
            );

            if (now()->lt($appointmentStart)) {
                throw ValidationException::withMessages([
                    'appointment' => 'لا يمكن تنفيذ الموعد قبل موعد بدايته.',
                ]);
            }

            $therapistIdsToLock = DB::table('appointment_session_therapist as ast')
                ->join(
                    'appointment_sessions as aps',
                    'aps.id',
                    '=',
                    'ast.appointment_session_id'
                )
                ->where('aps.appointment_id', $appointment->id)
                ->distinct()
                ->orderBy('ast.therapist_id')
                ->pluck('ast.therapist_id')
                ->map(fn($id) => (int) $id)
                ->values();

            $lockedTherapistIds = [];

            foreach ($therapistIdsToLock as $therapistId) {
                $lockedTherapist = Therapist::whereKey($therapistId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedTherapistIds[] = (int) $lockedTherapist->id;
            }

            $sessions = $appointment->sessions()
                ->with([
                    'sessionType.products',
                    'therapists',
                ])
                ->lockForUpdate()
                ->orderBy('id')
                ->get();

            if ($sessions->isEmpty()) {
                throw ValidationException::withMessages([
                    'appointment' => 'لا توجد جلسات داخل هذا الموعد.',
                ]);
            }

            $linkedTherapistIds = $sessions
                ->flatMap(fn($session) => $session->therapists->pluck('id'))
                ->map(fn($id) => (int) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            if ($linkedTherapistIds !== $lockedTherapistIds) {
                throw ValidationException::withMessages([
                    'appointment' => 'تغير ارتباط الأخصائيين بالجلسات أثناء التنفيذ. أعد المحاولة.',
                ]);
            }

            foreach ($sessions as $session) {

                if ($session->status !== 'scheduled') {
                    throw ValidationException::withMessages([
                        'appointment' => 'توجد جلسة غير قابلة للتنفيذ داخل الموعد.',
                    ]);
                }

                if ($session->therapists->isEmpty()) {
                    throw ValidationException::withMessages([
                        'appointment' => 'توجد جلسة بدون أخصائي.',
                    ]);
                }

                SessionType::whereKey($session->session_type_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // حساب عمولة مستقلة لكل أخصائي على السعر الأصلي قبل الخصم.
                // حساب عمولة مستقلة لكل أخصائي على السعر الأصلي قبل الخصم.
                $priceCents = $this->toCents($session->price);

                foreach ($session->therapists as $therapist) {

                    $commissionPercentage = (string) $therapist->commission_percentage;

                    $percentageBasisPoints = $this->toCents(
                        $commissionPercentage
                    );

                    $commissionCents = intdiv(
                        ($priceCents * $percentageBasisPoints) + 5000,
                        10000
                    );

                    $commissionAmount = $this->fromCents($commissionCents);

                    DB::table('appointment_session_therapist')
                        ->where('appointment_session_id', $session->id)
                        ->where('therapist_id', $therapist->id)
                        ->update([
                            'commission_percentage' => $commissionPercentage,
                            'commission_amount' => $commissionAmount,
                            'updated_at' => now(),
                        ]);
                }
                // خصم جلسة الاشتراك عند التنفيذ فقط.
                if ($session->subscription_id) {
                    $this->deductSubscriptionSession($session);
                }

                // استهلاك المنتجات المرتبطة بنوع الجلسة.
                $this->consumeSessionProducts($session);

                // الأعمدة القديمة تظل محفوظة للتوافق مع البيانات التاريخية.
                $session->update([
                    'status' => 'completed',
                ]);
            }

            $appointment->update([
                'status' => 'completed',
            ]);
        });

        return back()->with(
            'success',
            'تم تنفيذ الموعد بالكامل وخصم الجلسات والمنتجات بنجاح.'
        );
    }
    /**
     * إلغاء الموعد:
     * deduct_sessions = 1 => إلغاء مع خصم.
     * deduct_sessions = 0 => إلغاء بدون خصم.
     */
    public function cancel(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'deduct_sessions' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($appointment, $data) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'appointment' => 'لا يمكن إلغاء هذا الموعد.',
                ]);
            }

            $sessions = $appointment->sessions()
                ->lockForUpdate()
                ->get();

            foreach ($sessions as $session) {

                if ($session->status !== 'scheduled') {
                    continue;
                }

                if ($data['deduct_sessions'] && $session->subscription_id) {
                    $this->deductSubscriptionSession($session);
                }

                $session->update([
                    'status' => 'cancelled',
                ]);
            }

            $appointment->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
        });

        $message = $data['deduct_sessions']
            ? 'تم إلغاء الموعد مع خصم الجلسات.'
            : 'تم إلغاء الموعد بدون خصم الجلسات.';

        return back()->with('success', $message);
    }

    /**
     * لا نحذف المواعيد حتى نحافظ على سجلها.
     */
    public function destroy(Appointment $appointment)
    {
        return back()->withErrors([
            'appointment' => 'لا يمكن حذف المواعيد. استخدم خاصية الإلغاء.',
        ]);
    }

    /**
     * التحقق من بيانات الموعد.
     */
    private function validateAppointment(Request $request): array
    {
        return $request->validate([

            'patient_id' => [
                'required',
                'exists:patients,id',
            ],

            'appointment_date' => [
                'required',
                'date',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'discount' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'sessions' => [
                'required',
                'array',
                'min:1',
            ],

            'sessions.*.session_type_id' => [
                'required',
                'exists:session_types,id',
            ],

            'sessions.*.subscription_id' => [
                'nullable',
                'exists:subscriptions,id',
            ],

            'sessions.*.therapist_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'sessions.*.therapist_ids.*' => [
                'required',
                'distinct',
                'exists:therapists,id',
            ],
        ]);
    }

    /**
     * إنشاء جلسات الموعد وحساب أوقاتها.
     */
    private function createAppointmentSessions(
        Appointment $appointment,
        array $data
    ): void {

        $currentTime = Carbon::createFromFormat(
            'H:i',
            $data['start_time']
        );

        $individualTotalCents = 0;

        foreach ($data['sessions'] as $index => $sessionData) {

            $sessionType = SessionType::whereKey(
                $sessionData['session_type_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (!$sessionType->is_active) {
                throw ValidationException::withMessages([
                    'sessions' => 'أحد أنواع الجلسات غير مفعل.',
                ]);
            }

            /*
             * الحفاظ على ترتيب الأخصائيين القادم من الفورم.
             * لا نستخدم ترتيب نتيجة whereIn لتحديد ترتيب التقسيم.
             */
            $therapistIds = array_values(array_unique(
                array_map(
                    'intval',
                    $sessionData['therapist_ids']
                )
            ));

            $therapists = Therapist::whereIn('id', $therapistIds)
                ->where('is_active', true)
                ->get();

            if ($therapists->count() !== count($therapistIds)) {
                throw ValidationException::withMessages([
                    'sessions' => 'يوجد أخصائي غير موجود أو غير مفعل.',
                ]);
            }

            // الريكفري يسمح بأخصائي واحد فقط.
            if (
                $sessionType->category === 'recovery'
                && count($therapistIds) !== 1
            ) {
                throw ValidationException::withMessages([
                    'sessions' => 'جلسة الريكفري يجب أن يكون لها أخصائي واحد فقط.',
                ]);
            }

            $subscriptionId = $sessionData['subscription_id'] ?? null;

            if ($subscriptionId) {

                $this->validateSubscriptionAvailability(
                    $appointment->patient_id,
                    $subscriptionId,
                    $sessionType->id
                );

            } else {

                $individualTotalCents += $this->toCents(
                    $sessionType->price
                );
            }

            $startTime = $currentTime->copy();

            $duration = (int) $sessionType->duration;

            $endTime = $startTime->copy()->addMinutes($duration);

            /*
             * تقسيم مدة الجلسة بالتساوي بين الأخصائيين.
             * الدقيقة الإضافية تذهب للأخصائي الأول.
             */

            $therapistCount = count($therapistIds);

            // لا نسمح بتقسيم الجلسة إلى فترات صفرية.
            if ($duration < $therapistCount) {
                throw ValidationException::withMessages([
                    'sessions' => 'عدد الأخصائيين أكبر من عدد الدقائق المتاحة للجلسة.',
                ]);
            }

            $baseDuration = intdiv(
                $duration,
                $therapistCount
            );

            $remainingMinutes = $duration % $therapistCount;

            $therapistSlots = [];

            $therapistCurrentTime = $startTime->copy();

            foreach ($therapistIds as $therapistIndex => $therapistId) {

                $therapistDuration = $baseDuration;

                if ($therapistIndex < $remainingMinutes) {
                    $therapistDuration++;
                }

                $therapistStart = $therapistCurrentTime->copy();

                $therapistEnd = $therapistStart->copy()->addMinutes(
                    $therapistDuration
                );

                $therapistSlots[$therapistId] = [
                    'start_time' => $therapistStart->format('H:i:s'),
                    'end_time' => $therapistEnd->format('H:i:s'),
                ];

                $therapistCurrentTime = $therapistEnd;
            }

            /*
             * فحص التعارض حسب التوقيت المخصص لكل أخصائي.
             */
            $this->validateTherapistAvailability(
                $therapistSlots,
                $appointment->appointment_date,
                $appointment->id
            );

            // إنشاء الجلسة نفسها مرة واحدة بمدتها الكاملة.
            $session = AppointmentSession::create([
                'appointment_id' => $appointment->id,
                'session_type_id' => $sessionType->id,
                'subscription_id' => $subscriptionId,
                'session_name' => $sessionType->name,
                'duration' => $sessionType->duration,
                'price' => $sessionType->price,
                'discount' => 0,
                'sort_order' => $index + 1,
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'status' => 'scheduled',
                'is_deducted' => false,
                'commission_percentage' => 0,
                'commission_amount' => 0,
            ]);

            /*
             * حفظ وقت البداية والنهاية لكل أخصائي
             * داخل جدول appointment_session_therapist.
             */
            $pivotData = [];

            foreach ($therapistSlots as $therapistId => $times) {
                $pivotData[$therapistId] = [
                    'start_time' => $times['start_time'],
                    'end_time' => $times['end_time'],
                    'commission_percentage' => 0,
                    'commission_amount' => 0,
                    'commission_payout_id' => null,
                ];
            }

            $session->therapists()->sync($pivotData);

            // الجلسة التالية تبدأ بعد انتهاء الجلسة الحالية بالكامل.
            $currentTime = $endTime;
        }

        $appointment->update([
            'end_time' => $currentTime->format('H:i:s'),
        ]);

        $appointment->individual_total = $this->fromCents(
            $individualTotalCents
        );

        $appointment->save();
    }

    /**
     * التحقق من توفر جلسة في الاشتراك.
     */
    private function validateSubscriptionAvailability(
        int $patientId,
        int $subscriptionId,
        int $sessionTypeId
    ): void {

        $subscription = Subscription::whereKey($subscriptionId)
            ->where('patient_id', $patientId)
            ->where('status', 'active')
            ->lockForUpdate()
            ->first();

        if (!$subscription) {
            throw ValidationException::withMessages([
                'sessions' => 'الاشتراك غير موجود أو غير نشط أو لا يخص هذا المريض.',
            ]);
        }

        $pivot = DB::table('subscription_session_type')
            ->where('subscription_id', $subscriptionId)
            ->where('session_type_id', $sessionTypeId)
            ->lockForUpdate()
            ->first();

        if (!$pivot) {
            throw ValidationException::withMessages([
                'sessions' => 'نوع الجلسة غير موجود داخل الاشتراك المحدد.',
            ]);
        }

        // الجلسات المحجوزة ولم تُنفذ بعد.
        $reserved = AppointmentSession::where('subscription_id', $subscriptionId)
            ->where('session_type_id', $sessionTypeId)
            ->where('status', 'scheduled')
            ->count();

        $available = (int) $pivot->remaining_quantity - $reserved;

        if ($available < 1) {
            throw ValidationException::withMessages([
                'sessions' => 'لا توجد جلسات متاحة من هذا النوع في الاشتراك.',
            ]);
        }
    }

    /**
     * منع تعارض مواعيد الأخصائيين حسب التوقيت المخصص لكل أخصائي.
     */
    private function validateTherapistAvailability(
        array $therapistSlots,
        string|Carbon $date,
        ?int $exceptAppointmentId = null
    ): void {

        $date = Carbon::parse($date)->toDateString();

        foreach ($therapistSlots as $therapistId => $times) {

            $conflict = DB::table('appointment_session_therapist as ast')
                ->join(
                    'appointment_sessions as aps',
                    'aps.id',
                    '=',
                    'ast.appointment_session_id'
                )
                ->join(
                    'appointments as a',
                    'a.id',
                    '=',
                    'aps.appointment_id'
                )
                ->where('ast.therapist_id', $therapistId)
                ->whereDate('a.appointment_date', $date)
                ->where('a.status', 'scheduled')
                ->where('aps.status', 'scheduled')

                // استخدام وقت الأخصائي، أو وقت الجلسة للسجلات القديمة.
                ->whereRaw(
                    'COALESCE(ast.start_time, aps.start_time) < ?',
                    [$times['end_time']]
                )
                ->whereRaw(
                    'COALESCE(ast.end_time, aps.end_time) > ?',
                    [$times['start_time']]
                )
                ->when(
                    $exceptAppointmentId,
                    fn($query) => $query->where(
                        'a.id',
                        '!=',
                        $exceptAppointmentId
                    )
                )
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'sessions' => 'أحد الأخصائيين لديه موعد آخر متداخل مع التوقيت المخصص له.',
                ]);
            }
        }
    }

    /**
     * خصم جلسة واحدة من الاشتراك.
     */
    private function deductSubscriptionSession(
        AppointmentSession $session
    ): void {

        if ($session->is_deducted) {
            return;
        }

        $pivot = DB::table('subscription_session_type')
            ->where('subscription_id', $session->subscription_id)
            ->where('session_type_id', $session->session_type_id)
            ->lockForUpdate()
            ->first();

        if (!$pivot || $pivot->remaining_quantity < 1) {
            throw ValidationException::withMessages([
                'sessions' => 'رصيد الجلسات غير كافٍ لإتمام العملية.',
            ]);
        }

        DB::table('subscription_session_type')
            ->where('subscription_id', $session->subscription_id)
            ->where('session_type_id', $session->session_type_id)
            ->update([
                'used_quantity' => DB::raw('used_quantity + 1'),
                'remaining_quantity' => DB::raw('remaining_quantity - 1'),
                'updated_at' => now(),
            ]);

        $session->update([
            'is_deducted' => true,
        ]);
    }

    /**
     * استهلاك المنتجات المرتبطة بنوع الجلسة.
     */
    private function consumeSessionProducts(
        AppointmentSession $session
    ): void {

        $products = DB::table('product_session_type')
            ->where('session_type_id', $session->session_type_id)
            ->get();

        foreach ($products as $item) {

            $product = Product::whereKey($item->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'sessions' => 'أحد المنتجات المرتبطة بالجلسة غير موجود.',
                ]);
            }

            $requiredQuantityCents = $this->toCents(
                (string) $item->quantity
            );

            $availableQuantityCents = $this->toCents(
                (string) $product->quantity
            );

            if ($availableQuantityCents < $requiredQuantityCents) {
                throw ValidationException::withMessages([
                    'sessions' => "الكمية غير كافية للمنتج: {$product->name}",
                ]);
            }

            $product->update([
                'quantity' => $this->fromCents(
                    $availableQuantityCents - $requiredQuantityCents
                ),
            ]);
        }
    }

    /**
     * حساب إجمالي الجلسات الفردية والخصم.
     * الخصم لا يطبق على جلسات الاشتراكات.
     */
    private function updateAppointmentTotals(
        Appointment $appointment,
        int $discountCents
    ): void {

        $individualTotalCents = $this->toCents(
            $appointment->individual_total
        );

        if ($discountCents > $individualTotalCents) {
            throw ValidationException::withMessages([
                'discount' => 'الخصم لا يمكن أن يتجاوز إجمالي الجلسات الفردية.',
            ]);
        }

        $appointment->update([
            'individual_total' => $this->fromCents($individualTotalCents),
            'discount' => $this->fromCents($discountCents),
            'final_total' => $this->fromCents(
                $individualTotalCents - $discountCents
            ),
        ]);

        // توزيع الخصم على الجلسات الفردية بنسبة سعر كل جلسة.
        if ($individualTotalCents > 0 && $discountCents > 0) {

            $sessions = $appointment->sessions()
                ->whereNull('subscription_id')
                ->get();

            $distributedDiscountCents = 0;

            foreach ($sessions as $index => $session) {

                if ($index === $sessions->count() - 1) {

                    $sessionDiscountCents = $discountCents
                        - $distributedDiscountCents;

                } else {

                    $sessionPriceCents = $this->toCents(
                        $session->price
                    );

                    $sessionDiscountCents = intdiv(
                        ($discountCents * $sessionPriceCents)
                        + intdiv($individualTotalCents, 2),
                        $individualTotalCents
                    );

                    $distributedDiscountCents += $sessionDiscountCents;
                }

                $session->update([
                    'discount' => $this->fromCents(
                        $sessionDiscountCents
                    ),
                ]);
            }
        }
    }

    /**
     * تحويل المبلغ إلى قروش لتجنب مشاكل float.
     */
    private function toCents(string|int|float $amount): int
    {
        [$whole, $fraction] = array_pad(
            explode('.', (string) $amount, 2),
            2,
            ''
        );

        return ((int) $whole * 100)
            + (int) str_pad(
                substr($fraction, 0, 2),
                2,
                '0'
            );
    }

    /**
     * تحويل القروش إلى مبلغ عشري.
     */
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
    public function history(Request $request)
    {
        $appointments = Appointment::with('patient')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->whereHas('patient', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('from'), function ($query) use ($request) {
                $query->whereDate('appointment_date', '>=', $request->from);
            })
            ->when($request->filled('to'), function ($query) use ($request) {
                $query->whereDate('appointment_date', '<=', $request->to);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderByDesc('appointment_date')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        return view('appointments.history', compact('appointments'));
    }
}
