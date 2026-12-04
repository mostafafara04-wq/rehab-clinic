<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

it('does not render the notification bell for users without its permission', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('welcome'))
        ->assertOk()
        ->assertDontSee('notificationButton');
});

it('renders the notification bell for users with its permission', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('notifications.delete', 'web');
    $user = User::factory()->create();
    $user->givePermissionTo('notifications.delete');
    $this->actingAs($user);

    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('notificationButton');
});
