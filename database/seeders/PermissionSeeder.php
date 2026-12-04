<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [

            // Subscriptions
            'subscriptions.view',
            'subscriptions.create',
            'subscriptions.edit',
            'subscriptions.delete',
            'subscriptions.freeze',
            'subscriptions.unfreeze',
            'subscriptions.refund',

            // Patients
            'patients.view',
            'patients.create',
            'patients.edit',
            'patients.delete',

            // Appointments
            'appointments.view',
            'appointments.create',
            'appointments.edit',
            'appointments.delete',
            'appointments.complete',
            'appointments.cancel',
            'appointments.history.view',

            // Products
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            'products.shortages.view',
            'products.shortages.pdf',

            // Therapists
            'therapists.view',
            'therapists.create',
            'therapists.edit',
            'therapists.delete',

            // Therapist Commissions
            'therapist-commissions.view',
            'therapist-commissions.payout',

            // Session Types
            'session-types.view',
            'session-types.create',
            'session-types.edit',
            'session-types.delete',

            // Cashbox
            'cashbox.view',

            // Notifications
            'notifications.delete',

            // Expenses
            'expenses.view',
            'expenses.create',
            'expenses.edit',
            'expenses.delete',

            // Payments
            'payments.view',
            'payments.create',

            // Packages
            'packages.view',
            'packages.create',
            'packages.edit',
            'packages.delete',

            // Reports
            'reports.view',

            // Roles
            'roles.view',
            'roles.create',
            'roles.permissions',
            'roles.delete',

            // Users
            'users.view',
            'users.assign-role',

            // Calls
            'calls.view',
            'calls.create',
            'calls.edit',
            'calls.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}