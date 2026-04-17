<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects unauthenticated users away from /admin', function () {
    $this->get('/admin')->assertRedirect();
});

it('allows admin to log in with correct credentials', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'filament-admin@test.com',
    ]);

    $this->post('/login', [
        'email' => 'filament-admin@test.com',
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($admin);

    $this->get('/admin')->assertOk();
});

it('allows an admin user to access the admin panel', function () {
    $admin = makeFilamentAdmin();

    $this->actingAs($admin)->get('/admin')->assertOk();
});

it('forbids non-admin users from accessing the admin panel', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)->get('/admin')->assertForbidden();
});
