@extends('public.layouts.app')

@section('content')
<section class="produk-detail-section">
    <div class="produk-detail-breadcrumb">
        <a href="{{ route('home') }}#produk-section" class="btn-back-store">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Katalog
        </a>
    </div>

    <div class="produk-detail-card">
        <div class="produk-detail-media">
            @if ($produk->kategori)
                <span class="produk-category-pill">{{ $produk->kategori->kategori_hp }}</span>
            @endif
            @if ($produk->foto)
                <img
                    src="{{ asset('storage/' . $produk->foto) }}"
                    alt="{{ $produk->nama_produk }}"
                >
            @else
                <div class="kategori-image-fallback">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            @endif
        </div>

        <div class="produk-detail-info">
            <span class="kategori-eyebrow">DETAIL PRODUK JPHONE</span>
            <h1 class="produk-detail-title">{{ $produk->nama_produk }}</h1>

            <div class="produk-detail-price">
                Rp {{ number_format((int) $produk->harga, 0, ',', '.') }}
            </div>

            <div class="produk-detail-desc-box">
                <h3>Deskripsi Produk</h3>
                <p>{{ $produk->deskripsi }}</p>
            </div>

            <div class="produk-detail-actions">
                <a href="{{ route('products.buy', $produk) }}" class="btn-beli-wa">
                    <i class="fa-brands fa-whatsapp"></i>
                    Beli
                </a>
                <a href="{{ route('home') }}#produk-section" class="btn-secondary-store">
                    Lihat Produk Lain
                </a>
            </div>

            @guest
                <p class="produk-login-note">
                    <i class="fa-solid fa-lock"></i>
                    Anda perlu <a href="{{ route('login') }}">login</a> terlebih dahulu sebelum membeli melalui WhatsApp.
                </p>
            @endguest
        </div>
    </div>
</section>
@endsection
