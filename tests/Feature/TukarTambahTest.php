<?php

use App\Models\TukarTambah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('public tukar tambah page renders properly', function () {
    $this->get(route('tukartambah.index'))
        ->assertStatus(200)
        ->assertViewIs('public.TukarTambah.index')
        ->assertSee('Upgrade iPhone kamu.');
});

test('customer can submit tukar tambah request with photos', function () {
    Storage::fake('public');

    $response = $this->post(route('tukartambah.store'), [
        'nama' => 'Rizky Pratama',
        'no_whatsapp' => '081234567890',
        'email' => 'rizky@example.com',
        'model_lama' => 'iPhone 13',
        'storage' => '128 GB',
        'battery_health' => 88,
        'warna' => 'Midnight',
        'kondisi_fisik' => 'Sangat Baik',
        'kelengkapan' => 'Lengkap',
        'kondisi_fungsi' => 'Normal semua',
        'foto_iphone' => [UploadedFile::fake()->image('iphone13.jpg')],
        'model_tujuan' => 'iPhone 15 Pro',
        'storage_tujuan' => '256 GB',
        'catatan' => 'Bisa COD',
    ]);

    $response->assertRedirect(route('tukartambah.index'))
        ->assertSessionHas('success', 'Pengajuan tukar tambah berhasil dikirim!');

    $pengajuan = TukarTambah::first();

    expect($pengajuan)->not->toBeNull()
        ->and($pengajuan->nama)->toBe('Rizky Pratama')
        ->and($pengajuan->status)->toBe('Menunggu')
        ->and($pengajuan->foto_iphone)->toHaveCount(1);

    Storage::disk('public')->assertExists($pengajuan->foto_iphone[0]);
});

test('guests and non-admin users cannot access admin tukar tambah', function () {
    $this->get(route('admin.tukartambah.index'))
        ->assertRedirect(route('login'));

    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route('admin.tukartambah.index'))
        ->assertRedirect(route('home'));
});

test('admin can view, update status, and delete tukar tambah submissions', function () {
    Storage::fake('public');

    $photoPath = UploadedFile::fake()->image('unit.jpg')->store('tukar-tambah', 'public');

    $pengajuan = TukarTambah::create([
        'nama' => 'Siti Aminah',
        'no_whatsapp' => '085612345678',
        'email' => 'siti@example.com',
        'model_lama' => 'iPhone 12',
        'storage' => '128 GB',
        'battery_health' => 84,
        'kondisi_fisik' => 'Baik',
        'kelengkapan' => 'Unit Saja',
        'foto_iphone' => [$photoPath],
        'model_tujuan' => 'iPhone 15',
        'storage_tujuan' => '128 GB',
        'status' => 'Menunggu',
    ]);

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.tukartambah.index'))
        ->assertStatus(200)
        ->assertViewIs('admin.TukarTambah.index')
        ->assertSee('Siti Aminah')
        ->assertSee('iPhone 12')
        ->assertSee('iPhone 15');

    $this->actingAs($admin)
        ->patch(route('admin.tukartambah.status', $pengajuan), [
            'status' => 'Disetujui',
        ])
        ->assertRedirect(route('admin.tukartambah.index'))
        ->assertSessionHas('success', 'Status pengajuan tukar tambah berhasil diperbarui.');

    expect($pengajuan->fresh()->status)->toBe('Disetujui');

    $this->actingAs($admin)
        ->delete(route('admin.tukartambah.destroy', $pengajuan))
        ->assertRedirect(route('admin.tukartambah.index'))
        ->assertSessionHas('success', 'Pengajuan tukar tambah berhasil dihapus.');

    expect(TukarTambah::count())->toBe(0);
    Storage::disk('public')->assertMissing($photoPath);
});
