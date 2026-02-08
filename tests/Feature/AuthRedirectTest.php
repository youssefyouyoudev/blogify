<?php

use App\Models\User;

it('redirects admins to dashboard after login', function (): void {
    $admin = User::factory()->admin()->create();

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $response->assertSessionHas('admin_token_valid', true);
});

it('redirects regular users to home after login', function (): void {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('home'));
    $response->assertSessionMissing('admin_token_valid');
});
