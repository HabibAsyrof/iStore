<?php

use App\Models\Iklan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

test('create page displays the add iklan form', function () {
    $response = $this->get(route('iklan.create'));

    $response->assertStatus(200)
        ->assertViewIs('admin.iklan.create')
        ->assertSee('Tambah Iklan')
        ->assertSee('Simpan Iklan')
        ->assertSee('View Iklan')
        ->assertSee('Create Iklan');
});

test('index page displays iklan submenu links in navbar', function () {
    $response = $this->get(route('iklan.index'));

    $response->assertStatus(200)
        ->assertSee(route('iklan.index'))
        ->assertSee(route('iklan.create'))
        ->assertSee('View Iklan')
        ->assertSee('Create Iklan');
});

test('iklan can be created with an image and deskripsi', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('promo.jpg');

    $response = $this->post(route('iklan.store'), [
        'foto' => $file,
        'deskripsi' => 'Promo besar akhir tahun JPhone',
    ]);

    $response->assertRedirect(route('iklan.index'))
        ->assertSessionHas('success', 'Iklan berhasil ditambahkan.');

    $iklan = Iklan::first();

    expect($iklan)->not->toBeNull()
        ->and($iklan->deskripsi)->toBe('Promo besar akhir tahun JPhone')
        ->and($iklan->foto)->toStartWith('iklan/');

    Storage::disk('public')->assertExists($iklan->foto);
});

test('iklan store validates required foto and deskripsi', function () {
    $response = $this->from(route('iklan.create'))
        ->post(route('iklan.store'), [
            'deskripsi' => '',
        ]);

    $response->assertRedirect(route('iklan.create'))
        ->assertSessionHasErrors(['foto', 'deskripsi']);

    expect(Iklan::count())->toBe(0);
});

test('iklan store rejects non-image foto', function () {
    $response = $this->from(route('iklan.create'))
        ->post(route('iklan.store'), [
            'foto' => UploadedFile::fake()->create('file.pdf', 100, 'application/pdf'),
            'deskripsi' => 'Deskripsi valid',
        ]);

    $response->assertRedirect(route('iklan.create'))
        ->assertSessionHasErrors(['foto']);

    expect(Iklan::count())->toBe(0);
});
