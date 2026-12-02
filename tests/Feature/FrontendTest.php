<?php

use App\Models\Iklan;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('homepage displays kategori cards and product cards', function () {
    Iklan::create([
        'foto' => 'iklan/banner.jpg',
        'deskripsi' => 'Banner iStore',
    ]);

    $kategori = Kategori::create([
        'kategori_hp' => 'iPhone 16',
        'image' => 'kategori/iphone16.png',
    ]);

    Produk::create([
        'kategori_id' => $kategori->id,
        'foto' => 'produk/iphone16-pro.png',
        'nama_produk' => 'iPhone 16 Pro',
        'deskripsi' => 'Chip A18 Pro dengan bodi titanium',
        'harga' => 20999000,
    ]);

    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertViewIs('public.index')
        ->assertSee('Kategori Pilihan')
        ->assertSee('iPhone 16')
        ->assertSee('storage/kategori/iphone16.png')
        ->assertSee('iPhone 16 Pro')
        ->assertSee('Rp 20.999.000')
        ->assertSee('storage/produk/iphone16-pro.png');
});

test('homepage can filter products by kategori and search query', function () {
    $iphoneCat = Kategori::create([
        'kategori_hp' => 'iPhone',
        'image' => 'kategori/iphone.png',
    ]);

    $macCat = Kategori::create([
        'kategori_hp' => 'Mac',
        'image' => 'kategori/mac.png',
    ]);

    Produk::create([
        'kategori_id' => $iphoneCat->id,
        'foto' => 'produk/iphone15.png',
        'nama_produk' => 'iPhone 15',
        'deskripsi' => 'Dynamic Island',
        'harga' => 14000000,
    ]);

    Produk::create([
        'kategori_id' => $macCat->id,
        'foto' => 'produk/macbook-air.png',
        'nama_produk' => 'MacBook Air M3',
        'deskripsi' => 'Laptop tipis bertenaga M3',
        'harga' => 17500000,
    ]);

    $this->get(route('home', ['kategori' => 'Mac']))
        ->assertStatus(200)
        ->assertSee('MacBook Air M3')
        ->assertDontSee('iPhone 15');

    $iphone16Cat = Kategori::create([
        'kategori_hp' => 'iPhone 16',
        'image' => 'kategori/iphone16.png',
    ]);

    Produk::create([
        'kategori_id' => $iphone16Cat->id,
        'foto' => 'produk/iphone16-pro.png',
        'nama_produk' => 'iPhone 16 Pro',
        'deskripsi' => 'Titanium',
        'harga' => 21000000,
    ]);

    $this->get(route('home', ['kategori' => 'iPhone']))
        ->assertStatus(200)
        ->assertSee('iPhone 15')
        ->assertSee('iPhone 16 Pro')
        ->assertDontSee('MacBook Air M3');

    $this->get(route('products.index', ['search' => 'Dynamic']))
        ->assertStatus(200)
        ->assertSee('iPhone 15')
        ->assertDontSee('MacBook Air M3');
});

test('homepage displays empty state when no kategori or produk exists', function () {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('Belum ada kategori yang tersedia saat ini.')
        ->assertSee('Belum ada produk yang tersedia saat ini.');
});
