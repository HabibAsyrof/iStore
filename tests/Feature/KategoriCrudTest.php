<?php

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

test('index page displays kategori list and navbar links', function () {
    $kategori = Kategori::create([
        'kategori_hp' => 'iPhone',
        'image' => 'kategori/iphone.png',
    ]);

    $response = $this->get(route('kategori.index'));

    $response->assertStatus(200)
        ->assertViewIs('admin.kategori.index')
        ->assertSee('iPhone')
        ->assertSee('kategori/iphone.png')
        ->assertSee('View Kategori')
        ->assertSee('Create Kategori');
});

test('create page displays the add kategori form', function () {
    $response = $this->get(route('kategori.create'));

    $response->assertStatus(200)
        ->assertViewIs('admin.kategori.create')
        ->assertSee('Tambah Kategori')
        ->assertSee('Simpan Kategori');
});

test('kategori can be created with kategori_hp and image', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image('macbook.png');

    $response = $this->post(route('kategori.store'), [
        'kategori_hp' => 'MacBook',
        'image' => $file,
    ]);

    $response->assertRedirect(route('kategori.index'))
        ->assertSessionHas('success', 'Kategori berhasil ditambahkan.');

    $kategori = Kategori::first();

    expect($kategori)->not->toBeNull()
        ->and($kategori->kategori_hp)->toBe('MacBook')
        ->and($kategori->image)->toStartWith('kategori/');

    Storage::disk('public')->assertExists($kategori->image);
});

test('kategori store validates required fields and image type', function () {
    $response = $this->from(route('kategori.create'))
        ->post(route('kategori.store'), [
            'kategori_hp' => '',
            'image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ]);

    $response->assertRedirect(route('kategori.create'))
        ->assertSessionHasErrors(['kategori_hp', 'image']);

    expect(Kategori::count())->toBe(0);
});

test('edit page displays existing kategori data', function () {
    $kategori = Kategori::create([
        'kategori_hp' => 'iPad',
        'image' => 'kategori/ipad.png',
    ]);

    $response = $this->get(route('kategori.edit', $kategori));

    $response->assertStatus(200)
        ->assertViewIs('admin.kategori.edit')
        ->assertViewHas('kategori', fn (Kategori $model) => $model->is($kategori))
        ->assertSee('iPad')
        ->assertSee('kategori/ipad.png');
});

test('kategori can be updated without replacing image', function () {
    $kategori = Kategori::create([
        'kategori_hp' => 'iPad',
        'image' => 'kategori/ipad.png',
    ]);

    $response = $this->put(route('kategori.update', $kategori), [
        'kategori_hp' => 'iPad Pro',
    ]);

    $response->assertRedirect(route('kategori.index'))
        ->assertSessionHas('success', 'Kategori berhasil diperbarui.');

    $kategori->refresh();

    expect($kategori->kategori_hp)->toBe('iPad Pro')
        ->and($kategori->image)->toBe('kategori/ipad.png');
});

test('kategori can be updated with a new image and deletes the old image', function () {
    Storage::fake('public');

    $oldPath = UploadedFile::fake()->image('lama.jpg')->store('kategori', 'public');

    $kategori = Kategori::create([
        'kategori_hp' => 'Watch',
        'image' => $oldPath,
    ]);

    $response = $this->put(route('kategori.update', $kategori), [
        'kategori_hp' => 'Apple Watch',
        'image' => UploadedFile::fake()->image('baru.png'),
    ]);

    $response->assertRedirect(route('kategori.index'))
        ->assertSessionHas('success', 'Kategori berhasil diperbarui.');

    $kategori->refresh();

    expect($kategori->kategori_hp)->toBe('Apple Watch')
        ->and($kategori->image)->not->toBe($oldPath);

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($kategori->image);
});

test('kategori can be deleted along with its stored image', function () {
    Storage::fake('public');

    $imagePath = UploadedFile::fake()->image('airpods.png')->store('kategori', 'public');

    $kategori = Kategori::create([
        'kategori_hp' => 'AirPods',
        'image' => $imagePath,
    ]);

    $response = $this->delete(route('kategori.destroy', $kategori));

    $response->assertRedirect(route('kategori.index'))
        ->assertSessionHas('success', 'Kategori berhasil dihapus.');

    expect(Kategori::count())->toBe(0);
    Storage::disk('public')->assertMissing($imagePath);
});
