<?php

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

test('index page displays produk list and navbar links', function () {
    $kategori = Kategori::create([
        'kategori_hp' => 'iPhone',
        'image' => 'kategori/iphone.png',
    ]);

    Produk::create([
        'kategori_id' => $kategori->id,
        'foto' => 'produk/iphone16.png',
        'nama_produk' => 'iPhone 16 Pro Max',
        'deskripsi' => 'Kamera 48MP dengan A18 Pro',
        'harga' => 22999000,
    ]);

    $response = $this->get(route('produk.index'));

    $response->assertStatus(200)
        ->assertViewIs('admin.product.index')
        ->assertSee('iPhone 16 Pro Max')
        ->assertSee('Rp 22.999.000')
        ->assertSee('View Produk')
        ->assertSee('Create Produk');
});

test('create page displays add produk form with kategori options', function () {
    Kategori::create([
        'kategori_hp' => 'MacBook',
        'image' => 'kategori/mac.png',
    ]);

    $response = $this->get(route('produk.create'));

    $response->assertStatus(200)
        ->assertViewIs('admin.product.create')
        ->assertSee('Tambah Produk')
        ->assertSee('MacBook');
});

test('produk can be created with kategori relation and stored image', function () {
    Storage::fake('public');

    $kategori = Kategori::create([
        'kategori_hp' => 'iPad',
        'image' => 'kategori/ipad.png',
    ]);

    $response = $this->post(route('produk.store'), [
        'kategori_id' => $kategori->id,
        'foto' => UploadedFile::fake()->image('ipad-pro.png'),
        'nama_produk' => 'iPad Pro M4',
        'deskripsi' => 'Layar Tandem OLED Ultra Retina XDR',
        'harga' => 16999000,
    ]);

    $response->assertRedirect(route('produk.index'))
        ->assertSessionHas('success', 'Produk berhasil ditambahkan.');

    $produk = Produk::first();

    expect($produk)->not->toBeNull()
        ->and($produk->kategori_id)->toBe($kategori->id)
        ->and($produk->nama_produk)->toBe('iPad Pro M4')
        ->and((int) $produk->harga)->toBe(16999000)
        ->and($produk->foto)->toStartWith('produk/');

    Storage::disk('public')->assertExists($produk->foto);
});

test('produk store validates required fields and numeric harga', function () {
    $response = $this->from(route('produk.create'))
        ->post(route('produk.store'), [
            'nama_produk' => '',
            'deskripsi' => '',
            'harga' => -100,
        ]);

    $response->assertRedirect(route('produk.create'))
        ->assertSessionHasErrors(['foto', 'nama_produk', 'deskripsi', 'harga']);

    expect(Produk::count())->toBe(0);
});

test('produk can be updated and replaces old image when new image uploaded', function () {
    Storage::fake('public');

    $oldPath = UploadedFile::fake()->image('lama.jpg')->store('produk', 'public');

    $produk = Produk::create([
        'foto' => $oldPath,
        'nama_produk' => 'AirPods 3',
        'deskripsi' => 'Audio spasial',
        'harga' => 2799000,
    ]);

    $response = $this->put(route('produk.update', $produk), [
        'nama_produk' => 'AirPods 4 ANC',
        'deskripsi' => 'Peredam kebisingan aktif',
        'harga' => 3499000,
        'foto' => UploadedFile::fake()->image('baru.png'),
    ]);

    $response->assertRedirect(route('produk.index'))
        ->assertSessionHas('success', 'Produk berhasil diperbarui.');

    $produk->refresh();

    expect($produk->nama_produk)->toBe('AirPods 4 ANC')
        ->and((int) $produk->harga)->toBe(3499000)
        ->and($produk->foto)->not->toBe($oldPath);

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($produk->foto);
});

test('produk can be deleted along with its stored image', function () {
    Storage::fake('public');

    $imagePath = UploadedFile::fake()->image('watch.png')->store('produk', 'public');

    $produk = Produk::create([
        'foto' => $imagePath,
        'nama_produk' => 'Apple Watch Series 10',
        'deskripsi' => 'Layar OLED paling tipis',
        'harga' => 7499000,
    ]);

    $response = $this->delete(route('produk.destroy', $produk));

    $response->assertRedirect(route('produk.index'))
        ->assertSessionHas('success', 'Produk berhasil dihapus.');

    expect(Produk::count())->toBe(0);
    Storage::disk('public')->assertMissing($imagePath);
});
