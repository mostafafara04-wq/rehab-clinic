<?php

use App\Models\Package;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionInstallment;
use App\Models\SubscriptionRefund;
use App\Models\User;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $permissions = ['subscriptions.refund', 'payments.create'];
    foreach ($permissions as $permission) {
        Permission::findOrCreate($permission, 'web');
    }
    $user = User::factory()->create();
    $user->givePermissionTo($permissions);
    $this->actingAs($user);

    $patient = Patient::create(['name' => 'Test Patient', 'phone' => '01000000000']);
    $package = Package::create(['name' => 'Test Package', 'price' => '100.00']);
    $this->subscription = Subscription::create([
        'patient_id' => $patient->id,
        'package_id' => $package->id,
        'price' => '100.00',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'installments_count' => 1,
        'freeze_days_allowed' => 0,
        'status' => 'active',
    ]);
    $this->installment = SubscriptionInstallment::create([
        'subscription_id' => $this->subscription->id,
        'installment_number' => 1,
        'amount' => '100.00',
        'due_date' => '2026-01-01',
    ]);

    $this->postRefund = function (Subscription $subscription, string $amount, ?string $key = null) {
        return $this->post(route('subscription-refunds.store', $subscription), [
            'amount' => $amount,
            'refund_date' => '2026-11-25',
            'reason' => 'Test refund',
            'idempotency_key' => $key ?? (string) Str::uuid(),
        ]);
    };
    $this->recordPayment = function (SubscriptionInstallment $installment, string $amount = '100.00'): void {
        Payment::create([
            'subscription_installment_id' => $installment->id,
            'amount' => $amount,
            'payment_date' => '2026-11-01',
        ]);
    };
});

it('allows a refund smaller than the amount collected', function () {
    ($this->recordPayment)($this->installment);

    ($this->postRefund)($this->subscription, '40.00')->assertRedirect();

    expect(SubscriptionRefund::count())->toBe(1)
        ->and($this->subscription->fresh()->status)->toBe('refunded');
});

it('allows refunding the full amount collected', function () {
    ($this->recordPayment)($this->installment);

    ($this->postRefund)($this->subscription, '100.00')->assertRedirect();

    expect(SubscriptionRefund::sum('amount'))->toEqual(100);
});

it('rejects refunding more than the amount collected', function () {
    ($this->recordPayment)($this->installment);

    ($this->postRefund)($this->subscription, '100.01')->assertSessionHasErrors('amount');

    expect(SubscriptionRefund::count())->toBe(0);
});

it('rejects a refund when nothing has been collected', function () {
    ($this->postRefund)($this->subscription, '1.00')->assertSessionHasErrors('amount');

    expect(SubscriptionRefund::count())->toBe(0);
});

it('allows an additional independent refund within the collected balance', function () {
    ($this->recordPayment)($this->installment);
    ($this->postRefund)($this->subscription, '30.00')->assertRedirect();
    ($this->postRefund)($this->subscription, '70.00')->assertRedirect();

    expect(SubscriptionRefund::count())->toBe(2)
        ->and(SubscriptionRefund::sum('amount'))->toEqual(100);
});

it('does not record the same refund request twice', function () {
    ($this->recordPayment)($this->installment);
    $key = (string) Str::uuid();

    ($this->postRefund)($this->subscription, '40.00', $key)->assertRedirect();
    ($this->postRefund)($this->subscription, '40.00', $key)->assertRedirect();

    expect(SubscriptionRefund::count())->toBe(1);
});

it('rejects payments for a refunded subscription', function () {
    $this->subscription->update(['status' => 'refunded']);

    $this->post(route('payments.store'), [
        'patient_id' => $this->subscription->patient_id,
        'subscription_installment_id' => $this->installment->id,
        'amount' => '100.00',
        'payment_date' => '2026-11-25',
    ])->assertSessionHasErrors('subscription_installment_id');

    expect(Payment::count())->toBe(0);
});

it('serializes competing refund requests against the collected balance', function () {
    ($this->recordPayment)($this->installment, '50.00');

    ($this->postRefund)($this->subscription, '30.00')->assertRedirect();
    ($this->postRefund)($this->subscription, '30.00')->assertSessionHasErrors('amount');

    expect(SubscriptionRefund::sum('amount'))->toBeLessThanOrEqual(50);
});
