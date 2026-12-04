<?php

use App\Models\Appointment;
use App\Models\AppointmentSession;
use App\Models\Patient;
use App\Models\Product;
use App\Models\SessionType;
use App\Models\Therapist;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('appointments.complete', 'web');
    Permission::findOrCreate('appointments.create', 'web');

    $user = User::factory()->create();
    $user->givePermissionTo(['appointments.complete', 'appointments.create']);
    $this->actingAs($user);
});

it('consumes fractional product quantities to two decimal places', function (string $requiredQuantity) {
    $patient = Patient::create(['name' => 'Inventory Patient', 'phone' => uniqid('01')]);
    $type = SessionType::create([
        'name' => 'Inventory Rehab',
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '100.00',
        'is_active' => true,
    ]);
    $product = Product::create([
        'name' => 'Test cream',
        'unit' => 'ml',
        'price' => '1.00',
        'quantity' => '3.00',
    ]);
    $type->products()->attach($product->id, ['quantity' => $requiredQuantity]);

    $appointment = Appointment::create([
        'patient_id' => $patient->id,
        'appointment_date' => now()->subDay()->toDateString(),
        'start_time' => '00:00:00',
        'end_time' => '00:30:00',
        'status' => 'scheduled',
    ]);
    AppointmentSession::create([
        'appointment_id' => $appointment->id,
        'session_type_id' => $type->id,
        'session_name' => $type->name,
        'duration' => $type->duration,
        'price' => $type->price,
        'discount' => '0.00',
        'sort_order' => 1,
        'start_time' => '00:00:00',
        'end_time' => '00:30:00',
        'status' => 'scheduled',
        'is_deducted' => false,
    ]);

    $this->post(route('appointments.complete', $appointment))->assertRedirect();

    expect($product->fresh()->quantity)->toBe(number_format(3 - (float) $requiredQuantity, 2, '.', ''));
})->with(['0.50', '1.25', '1.50']);

it('rolls back appointment completion when fractional stock is insufficient', function () {
    $patient = Patient::create(['name' => 'Inventory Patient', 'phone' => uniqid('01')]);
    $type = SessionType::create([
        'name' => 'Inventory Rehab',
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '100.00',
        'is_active' => true,
    ]);
    $product = Product::create([
        'name' => 'Test cream',
        'unit' => 'ml',
        'price' => '1.00',
        'quantity' => '1.24',
    ]);
    $type->products()->attach($product->id, ['quantity' => '1.25']);

    $appointment = Appointment::create([
        'patient_id' => $patient->id,
        'appointment_date' => now()->subDay()->toDateString(),
        'start_time' => '00:00:00',
        'end_time' => '00:30:00',
        'status' => 'scheduled',
    ]);
    $session = AppointmentSession::create([
        'appointment_id' => $appointment->id,
        'session_type_id' => $type->id,
        'session_name' => $type->name,
        'duration' => $type->duration,
        'price' => $type->price,
        'discount' => '0.00',
        'sort_order' => 1,
        'start_time' => '00:00:00',
        'end_time' => '00:30:00',
        'status' => 'scheduled',
        'is_deducted' => false,
    ]);

    $this->post(route('appointments.complete', $appointment))
        ->assertSessionHasErrors('sessions');

    expect($product->fresh()->quantity)->toBe('1.24')
        ->and($appointment->fresh()->status)->toBe('scheduled')
        ->and($session->fresh()->status)->toBe('scheduled');
});

it('keeps individual session totals and distributed discounts exact to cents', function () {
    $patient = Patient::create(['name' => 'Discount Patient', 'phone' => uniqid('01')]);
    $therapist = Therapist::create([
        'name' => 'Discount Therapist',
        'commission_percentage' => '0.00',
        'is_active' => true,
    ]);
    $type = SessionType::create([
        'name' => 'Small value rehab',
        'category' => 'rehabilitation',
        'duration' => 30,
        'price' => '0.01',
        'is_active' => true,
    ]);

    $this->post(route('appointments.store'), [
        'patient_id' => $patient->id,
        'appointment_date' => now()->subDay()->toDateString(),
        'start_time' => '10:00',
        'discount' => '0.01',
        'sessions' => [
            ['session_type_id' => $type->id, 'therapist_ids' => [$therapist->id]],
            ['session_type_id' => $type->id, 'therapist_ids' => [$therapist->id]],
            ['session_type_id' => $type->id, 'therapist_ids' => [$therapist->id]],
        ],
    ])->assertRedirect();

    $appointment = Appointment::latest('id')->firstOrFail();
    $sessions = $appointment->sessions;

    expect($appointment->individual_total)->toBe('0.03')
        ->and($appointment->discount)->toBe('0.01')
        ->and($appointment->final_total)->toBe('0.02')
        ->and($sessions->sum(fn ($session) => (int) round((float) $session->discount * 100)))->toBe(1);
});
