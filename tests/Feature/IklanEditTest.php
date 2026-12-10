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

test('edit page displays existing iklan data', function () {
    $iklan = Iklan::create([
        'foto' => 'iklan/banner-lama.jpg',
        'deskripsi' => 'Promo iPhone terbaru',
    ]);

    $response = $this->get(route('iklan.edit', $iklan));

    $response->assertStatus(200)
        ->assertViewIs('admin.iklan.edit')
        ->assertViewHas('iklan', fn (Iklan $model) => $model->is($iklan))
        ->assertSee('Promo iPhone terbaru')
        ->assertSee('iklan/banner-lama.jpg');
});

test('iklan can be updated without replacing existing image', function () {
    $iklan = Iklan::create([
        'foto' => 'iklan/banner-lama.jpg',
        'deskripsi' => 'Deskripsi awal',
    ]);

    $response = $this->put(route('iklan.update', $iklan), [
        'deskripsi' => 'Deskripsi setelah diedit',
    ]);

    $response->assertRedirect(route('iklan.index'))
        ->assertSessionHas('success', 'Iklan berhasil diperbarui.');

    $iklan->refresh();

    expect($iklan->deskripsi)->toBe('Deskripsi setelah diedit')
        ->and($iklan->foto)->toBe('iklan/banner-lama.jpg');
});

test('iklan can be updated with a new image and deletes the old image', function () {
    Storage::fake('public');

    $oldFile = UploadedFile::fake()->image('lama.jpg');
    $oldPath = $oldFile->store('iklan', 'public');

    $iklan = Iklan::create([
        'foto' => $oldPath,
        'deskripsi' => 'Deskripsi awal',
    ]);

    $newFile = UploadedFile::fake()->image('baru.png');

    $response = $this->put(route('iklan.update', $iklan), [
        'foto' => $newFile,
        'deskripsi' => 'Deskripsi baru dengan gambar baru',
    ]);

    $response->assertRedirect(route('iklan.index'))
        ->assertSessionHas('success', 'Iklan berhasil diperbarui.');

    $iklan->refresh();

    expect($iklan->deskripsi)->toBe('Deskripsi baru dengan gambar baru')
        ->and($iklan->foto)->not->toBe($oldPath);

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($iklan->foto);
});

test('iklan update validates deskripsi and foto', function () {
    $iklan = Iklan::create([
        'foto' => 'iklan/banner-lama.jpg',
        'deskripsi' => 'Deskripsi valid',
    ]);

    $response = $this->from(route('iklan.edit', $iklan))
        ->put(route('iklan.update', $iklan), [
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'deskripsi' => '',
        ]);

    $response->assertRedirect(route('iklan.edit', $iklan))
        ->assertSessionHasErrors(['foto', 'deskripsi']);

    expect($iklan->fresh()->deskripsi)->toBe('Deskripsi valid');
});
