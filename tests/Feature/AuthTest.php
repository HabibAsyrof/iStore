<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when accessing admin routes', function (string $routeName) {
    $this->get(route($routeName))
        ->assertRedirect(route('login'));
})->with(['admin.index', 'iklan.index', 'kategori.index', 'produk.index']);

test('login page renders properly', function () {
    $this->get(route('login'))
        ->assertStatus(200)
        ->assertSee('Masuk ke Dashboard Admin iStore');
});

test('user can login with valid credentials and logout', function () {
    $user = User::factory()->create([
        'email' => 'admin@istore.com',
        'password' => 'secret123',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'admin@istore.com',
        'password' => 'secret123',
    ])->assertRedirect(route('admin.index'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('login fails with invalid password', function () {
    User::factory()->create([
        'email' => 'admin@istore.com',
        'password' => 'secret123',
    ]);

    $this->from(route('login'))
        ->post(route('login.attempt'), [
            'email' => 'admin@istore.com',
            'password' => 'salah',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
