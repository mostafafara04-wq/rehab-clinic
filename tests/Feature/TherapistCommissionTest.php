<?php

use App\Models\Appointment;
use App\Models\AppointmentSession;
use App\Models\Package;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionInstallment;
use App\Models\Therapist;
use App\Models\TherapistCommissionPayout;
use App\Models\SessionType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $permissions = [
        'appointments.complete',
        'therapist-commissions.view',
        'therapist-commissions.payout',
        'cashbox.view',
        'reports.view',
    ];
    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $this->actingAs($user);
    DB::connection()->getPdo()->sqliteCreateFunction(
        'CONCAT',
        fn (...$values) => implode('', $values),
        -1
    );

    $this->patient = Patient::create([
        'name' => 'Commission Test Patient',
        'phone' => '01000000001',
    ]);
    $this->therapist = Therapist::create([
        'name' => 'Commission Test Therapist',
        'commission_percentage' => '30.00',
        'is_active' => true,
    ]);
    $this->recoveryType = SessionType::create([
        'name' => 'Recovery 500',
        'category' => 'recovery',
        'duration' => 30,
        'price' => '500.00',
        'is_active' => true,
    ]);

    $this->makeAppointmentSession = function (SessionType $type, ?int $subscriptionId = null) {
        $appointment = Appointment::create([
            'patient_id' => $this->patient->id,
            'appointment_date' => now()->subDay()->toDateString(),
            'start_time' => '00:00:00',
            'end_time' => '00:30:00',
            'status' => 'scheduled',
        ]);

        $session = AppointmentSession::create([
            'appointment_id' => $appointment->id,
            'session_type_id' => $type->id,
            'subscription_id' => $subscriptionId,
            'session_name' => $type->name,
            'duration' => $type->duration,
            'price' => $type->price,
            'discount' => 0,
            'sort_order' => 1,
            'start_time' => '00:00:00',
            'end_time' => '00:30:00',
            'status' => 'scheduled',
            'is_deducted' => false,
            'commission_percentage' => 0,
            'commission_amount' => 0,
        ]);
        $session->therapists()->attach($this->therapist->id);

        return [$appointment, $session];
    };

    $this->fundCashbox = function (string $amount) {
        $package = Package::create(['name' => 'Funding package', 'price' => $amount]);
        $subscription = Subscription::create([
            'patient_id' => $this->patient->id,
            'package_id' => $package->id,
            'price' => $amount,
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'installments_count' => 1,
            'freeze_days_allowed' => 0,
            'status' => 'active',
        ]);
        $installment = SubscriptionInstallment::create([
            'subscription_id' => $subscription->id,
            'installment_number' => 1,
            'amount' => $amount,
            'due_date' => now()->toDateString(),
        ]);
        Payment::create([
            'subscription_installment_id' => $installment->id,
            'amount' => $amount,
            'payment_date' => now()->toDateString(),
        ]);
    };
});

it('calculates an individual recovery commission when the appointment is completed', function () {
    [$appointment, $session] = ($this->makeAppointmentSession)($this->recoveryType);

    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    expect($session->fresh()->commission_percentage)->toBe('30.00')
        ->and($session->fresh()->commission_amount)->toBe('150.00');
});

it('calculates a recovery commission for a subscription session', function () {
    $package = Package::create(['name' => 'Package 2000', 'price' => '2000.00']);
    $subscription = Subscription::create([
        'patient_id' => $this->patient->id,
        'package_id' => $package->id,
        'price' => '2000.00',
        'start_date' => now()->subMonth()->toDateString(),
        'end_date' => now()->addMonth()->toDateString(),
        'installments_count' => 1,
        'freeze_days_allowed' => 0,
        'status' => 'active',
    ]);
    DB::table('subscription_session_type')->insert([
        'subscription_id' => $subscription->id,
        'session_type_id' => $this->recoveryType->id,
        'total_quantity' => 1,
        'used_quantity' => 0,
        'remaining_quantity' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    [$appointment, $session] = ($this->makeAppointmentSession)($this->recoveryType, $subscription->id);

    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    expect($session->fresh()->commission_amount)->toBe('150.00');
});

it('does not calculate commission for rehabilitation sessions', function () {
    $rehabType = SessionType::create([
        'name' => 'Rehab',
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '500.00',
        'is_active' => true,
    ]);
    [$appointment, $session] = ($this->makeAppointmentSession)($rehabType);

    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    expect($session->fresh()->commission_percentage)->toBe('0.00')
        ->and($session->fresh()->commission_amount)->toBe('0.00');
});

it('uses session type price rather than package price', function () {
    $package = Package::create(['name' => 'Discounted package', 'price' => '120.00']);
    $subscription = Subscription::create([
        'patient_id' => $this->patient->id,
        'package_id' => $package->id,
        'price' => '120.00',
        'start_date' => now()->subMonth()->toDateString(),
        'end_date' => now()->addMonth()->toDateString(),
        'installments_count' => 1,
        'freeze_days_allowed' => 0,
        'status' => 'active',
    ]);
    DB::table('subscription_session_type')->insert([
        'subscription_id' => $subscription->id,
        'session_type_id' => $this->recoveryType->id,
        'total_quantity' => 1,
        'used_quantity' => 0,
        'remaining_quantity' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    [$appointment, $session] = ($this->makeAppointmentSession)($this->recoveryType, $subscription->id);

    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    expect($session->fresh()->commission_amount)->toBe('150.00');
});

it('keeps the commission rate and amount fixed at completion', function () {
    [$appointment, $session] = ($this->makeAppointmentSession)($this->recoveryType);
    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    $this->therapist->update(['commission_percentage' => '50.00']);
    $this->recoveryType->update(['price' => '800.00']);

    expect($session->fresh()->commission_percentage)->toBe('30.00')
        ->and($session->fresh()->commission_amount)->toBe('150.00');
});

it('does not list uncompleted sessions as payable commission', function () {
    [, $session] = ($this->makeAppointmentSession)($this->recoveryType);

    $this->get(route('therapist-commissions.index', ['therapist_id' => $this->therapist->id]))
        ->assertOk()
        ->assertSee('لا توجد جلسات Recovery مكتملة');

    expect($session->fresh()->commission_payout_id)->toBeNull();

    $this->post(route('therapist-commissions.store', $this->therapist), [
        'payout_date' => now()->toDateString(),
    ])->assertSessionHasErrors('payout');
    expect(TherapistCommissionPayout::count())->toBe(0);
});

it('rejects a zero commission payout for a completed rehab session', function () {
    ($this->fundCashbox)('1000.00');
    $rehabType = SessionType::create([
        'name' => 'Rehab',
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '500.00',
        'is_active' => true,
    ]);
    [$appointment] = ($this->makeAppointmentSession)($rehabType);
    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    $this->post(route('therapist-commissions.store', $this->therapist), [
        'payout_date' => now()->toDateString(),
    ])->assertSessionHasErrors('payout');

    expect(TherapistCommissionPayout::count())->toBe(0);
});

it('pays each completed recovery session only once', function () {
    ($this->fundCashbox)('1000.00');
    [$appointment, $session] = ($this->makeAppointmentSession)($this->recoveryType);
    $this->post(route('appointments.complete', $appointment))->assertRedirect();
    $completedAt = $session->fresh()->updated_at->format('Y-m-d H:i:s');

    $url = route('therapist-commissions.store', $this->therapist);
    $data = ['payout_date' => now()->toDateString(), 'notes' => ''];
    $this->post($url, $data)->assertRedirect();
    $this->from(route('therapist-commissions.index', ['therapist_id' => $this->therapist->id]))
        ->post($url, $data)
        ->assertSessionHasErrors('payout');

    expect(TherapistCommissionPayout::count())->toBe(1)
        ->and($session->fresh()->commission_payout_id)->toBe(TherapistCommissionPayout::first()->id)
        ->and($session->fresh()->updated_at->format('Y-m-d H:i:s'))->toBe($completedAt);
});

it('rejects payouts when the cashbox balance is insufficient', function () {
    [$appointment] = ($this->makeAppointmentSession)($this->recoveryType);
    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    $this->post(route('therapist-commissions.store', $this->therapist), [
        'payout_date' => now()->toDateString(),
    ])->assertSessionHasErrors('payout');

    expect(TherapistCommissionPayout::count())->toBe(0);
});

it('subtracts commission payouts from cashbox balance', function () {
    ($this->fundCashbox)('1000.00');
    [$appointment] = ($this->makeAppointmentSession)($this->recoveryType);
    $this->post(route('appointments.complete', $appointment))->assertRedirect();
    $this->post(route('therapist-commissions.store', $this->therapist), [
        'payout_date' => now()->toDateString(),
    ])->assertRedirect();

    $controller = new \App\Http\Controllers\ExpenseController();
    $balanceMethod = new ReflectionMethod($controller, 'getCashboxBalance');

    expect($balanceMethod->invoke($controller))->toBe(85000);

    $this->get(route('cashbox.index'))
        ->assertOk()
        ->assertViewHas('totalCommissionPayouts', 150)
        ->assertViewHas('balance', 850);
});

it('records later payouts without changing earlier payouts', function () {
    ($this->fundCashbox)('2000.00');
    [$firstAppointment] = ($this->makeAppointmentSession)($this->recoveryType);
    $this->post(route('appointments.complete', $firstAppointment))->assertRedirect();
    $this->post(route('therapist-commissions.store', $this->therapist), [
        'payout_date' => now()->toDateString(),
    ])->assertRedirect();
    $firstPayout = TherapistCommissionPayout::firstOrFail();

    [$secondAppointment] = ($this->makeAppointmentSession)($this->recoveryType);
    $this->post(route('appointments.complete', $secondAppointment))->assertRedirect();
    $this->post(route('therapist-commissions.store', $this->therapist), [
        'payout_date' => now()->toDateString(),
    ])->assertRedirect();

    expect($firstPayout->fresh()->amount)->toBe('150.00')
        ->and($firstPayout->sessions()->count())->toBe(1)
        ->and(TherapistCommissionPayout::count())->toBe(2);
});

it('paginates commission sessions while retaining totals for all sessions', function () {
    for ($index = 0; $index < 21; $index++) {
        [$appointment, $session] = ($this->makeAppointmentSession)($this->recoveryType);
        $appointment->update(['status' => 'completed']);
        $session->update([
            'status' => 'completed',
            'commission_percentage' => '30.00',
            'commission_amount' => '10.00',
        ]);
    }

    $this->get(route('therapist-commissions.index', ['therapist_id' => $this->therapist->id]))
        ->assertOk()
        ->assertViewHas('sessions', fn ($sessions) => $sessions->count() === 20 && $sessions->perPage() === 20)
        ->assertViewHas('sessionCount', 21)
        ->assertViewHas('dueAmount', 2100);
});

it('filters report commission payouts by payout date for daily and monthly reports', function () {
    TherapistCommissionPayout::create([
        'therapist_id' => $this->therapist->id,
        'amount' => '150.00',
        'payout_date' => '2026-11-25',
    ]);
    TherapistCommissionPayout::create([
        'therapist_id' => $this->therapist->id,
        'amount' => '50.00',
        'payout_date' => '2026-10-25',
    ]);

    expect(TherapistCommissionPayout::count())->toBe(2)
        ->and(TherapistCommissionPayout::whereDate('payout_date', '2026-11-25')->sum('amount'))->toEqual(150);

    $this->get(route('reports.index', ['type' => 'daily', 'date' => '2026-11-25']))
        ->assertOk()
        ->assertViewHas('totalCommissionPayouts', 150);

    $this->get(route('reports.index', ['type' => 'monthly', 'month' => '2026-11']))
        ->assertOk()
        ->assertViewHas('totalCommissionPayouts', 150)
        ->assertViewHas('totalExpensesWithCommissions', 150)
        ->assertViewHas('netMovement', -150);
});
