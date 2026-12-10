<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when accessing admin routes', function (string $routeName) {
    $this->get(route($routeName))
        ->assertRedirect(route('login'));
})->with(['admin.index', 'iklan.index', 'kategori.index', 'produk.index']);

test('non-admin users are redirected to home when accessing admin routes', function (string $routeName) {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertRedirect(route('home'));
})->with(['admin.index', 'iklan.index', 'kategori.index', 'produk.index']);

test('login page renders properly', function () {
    $this->get(route('login'))
        ->assertStatus(200)
        ->assertSee('Masuk ke Akun JPhone')
        ->assertSee('Buat Akun');
});

test('seeded admin login redirects to dashboard', function () {
    $this->seed(DatabaseSeeder::class);

    $this->post(route('login.attempt'), [
        'email' => 'admin@gmail.com',
        'password' => 'password',
    ])->assertRedirect(route('admin.index'));

    $this->assertAuthenticated();
    expect(auth()->user()->isAdmin())->toBeTrue();
});

test('non-admin login redirects to homepage', function () {
    $user = User::factory()->create([
        'email' => 'pembeli@example.com',
        'password' => 'secret123',
        'role' => 'user',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'pembeli@example.com',
        'password' => 'secret123',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('login with unregistered email redirects to register page', function () {
    $this->post(route('login.attempt'), [
        'email' => 'baru@example.com',
        'password' => 'secret123',
    ])->assertRedirect(route('register'))
        ->assertSessionHas('info');

    $this->assertGuest();
});

test('user can register a new account and is redirected to homepage', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertRedirect(route('home'));

    $user = User::where('email', 'budi@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('user');

    $this->assertAuthenticatedAs($user);
});

test('login fails with invalid password for existing user', function () {
    User::factory()->create([
        'email' => 'pembeli@example.com',
        'password' => 'secret123',
    ]);

    $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => 'pembeli@example.com',
            'password' => 'salah',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
