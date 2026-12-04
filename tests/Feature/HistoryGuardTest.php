<?php

use App\Models\Appointment;
use App\Models\AppointmentSession;
use App\Models\Package;
use App\Models\Patient;
use App\Models\SessionType;
use App\Models\Subscription;
use App\Models\Therapist;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $permissions = [
        'patients.delete',
        'session-types.delete',
        'session-types.edit',
        'subscriptions.edit',
        'therapist-commissions.view',
    ];
    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $this->actingAs($user);
});

it('prevents deleting a patient with appointments and shows a message', function () {
    $patient = Patient::create(['name' => 'Historical Patient', 'phone' => '01000000001']);
    Appointment::create([
        'patient_id' => $patient->id,
        'appointment_date' => '2026-01-01',
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => 'completed',
    ]);

    $this->delete(route('patients.destroy', $patient))
        ->assertRedirect(route('patients.index'))
        ->assertSessionHas('error');

    expect($patient->fresh())->not->toBeNull();
});

it('prevents deleting a patient with subscriptions and shows a message', function () {
    $patient = Patient::create(['name' => 'Historical Patient', 'phone' => '01000000002']);
    $package = Package::create(['name' => 'Historical Package', 'price' => '100.00']);
    Subscription::create([
        'patient_id' => $patient->id,
        'package_id' => $package->id,
        'price' => '100.00',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'installments_count' => 1,
        'freeze_days_allowed' => 0,
        'status' => 'active',
    ]);

    $this->delete(route('patients.destroy', $patient))
        ->assertRedirect(route('patients.index'))
        ->assertSessionHas('error');

    expect($patient->fresh())->not->toBeNull();
});

it('prevents deleting a session type used by an appointment and shows a message', function () {
    $patient = Patient::create(['name' => 'Historical Patient', 'phone' => '01000000003']);
    $type = SessionType::create([
        'name' => 'Historical Session',
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '100.00',
        'is_active' => true,
    ]);
    $appointment = Appointment::create([
        'patient_id' => $patient->id,
        'appointment_date' => '2026-01-01',
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => 'completed',
    ]);
    AppointmentSession::create([
        'appointment_id' => $appointment->id,
        'session_type_id' => $type->id,
        'session_name' => $type->name,
        'duration' => $type->duration,
        'price' => $type->price,
        'discount' => '0.00',
        'sort_order' => 1,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => 'completed',
        'is_deducted' => false,
    ]);

    $this->delete(route('session-types.destroy', $type))
        ->assertRedirect(route('session-types.index'))
        ->assertSessionHas('error');

    expect($type->fresh())->not->toBeNull();
});

it('does not allow changing a refunded subscription to a payable status', function () {
    $patient = Patient::create(['name' => 'Refunded Patient', 'phone' => '01000000004']);
    $package = Package::create(['name' => 'Refunded Package', 'price' => '100.00']);
    $subscription = Subscription::create([
        'patient_id' => $patient->id,
        'package_id' => $package->id,
        'price' => '100.00',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'installments_count' => 1,
        'freeze_days_allowed' => 0,
        'status' => 'refunded',
    ]);

    $this->put(route('subscriptions.update', $subscription), [
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'freeze_days_allowed' => 0,
        'status' => 'active',
        'notes' => null,
    ])->assertSessionHasErrors('status');

    expect($subscription->fresh()->status)->toBe('refunded');
});

it('allows editing other fields while keeping a refunded subscription refunded', function () {
    $patient = Patient::create(['name' => 'Refunded Patient', 'phone' => '01000000005']);
    $package = Package::create(['name' => 'Refunded Package', 'price' => '100.00']);
    $subscription = Subscription::create([
        'patient_id' => $patient->id,
        'package_id' => $package->id,
        'price' => '100.00',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'installments_count' => 1,
        'freeze_days_allowed' => 0,
        'status' => 'refunded',
    ]);

    $this->put(route('subscriptions.update', $subscription), [
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'freeze_days_allowed' => 2,
        'status' => 'refunded',
        'notes' => 'Updated note',
    ])->assertRedirect(route('subscriptions.index'));

    expect($subscription->fresh()->status)->toBe('refunded')
        ->and($subscription->fresh()->freeze_days_allowed)->toBe(2);
});

it('prevents reclassifying a session type with completed commission history', function () {
    $patient = Patient::create(['name' => 'Commission History Patient', 'phone' => '01000000006']);
    $therapist = Therapist::create([
        'name' => 'Commission History Therapist',
        'commission_percentage' => '30.00',
        'is_active' => true,
    ]);
    $type = SessionType::create([
        'name' => 'Historical Recovery',
        'category' => 'recovery',
        'duration' => 30,
        'price' => '500.00',
        'is_active' => true,
    ]);
    $appointment = Appointment::create([
        'patient_id' => $patient->id,
        'appointment_date' => '2026-01-01',
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => 'completed',
    ]);
    $session = AppointmentSession::create([
        'appointment_id' => $appointment->id,
        'session_type_id' => $type->id,
        'session_name' => $type->name,
        'duration' => $type->duration,
        'price' => $type->price,
        'discount' => '0.00',
        'sort_order' => 1,
        'start_time' => '10:00:00',
        'end_time' => '10:30:00',
        'status' => 'completed',
        'is_deducted' => false,
        'commission_percentage' => '30.00',
        'commission_amount' => '150.00',
    ]);
    $session->therapists()->attach($therapist->id);

    $this->put(route('session-types.update', $type), [
        'name' => $type->name,
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '500.00',
    ])->assertSessionHasErrors('category');

    expect($type->fresh()->category)->toBe('recovery');

    $this->get(route('therapist-commissions.index', ['therapist_id' => $therapist->id]))
        ->assertOk()
        ->assertViewHas('sessions', fn ($sessions) => $sessions->total() === 1);
});
