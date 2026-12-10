@extends('public.layouts.app')

@section('content')
    @include('public.layouts.iklan.ads')

    {{-- KEUNGGULAN JPHONE --}}
    <section class="store-highlights">
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h3>Produk Terjamin</h3>
                <p>Unit Apple original dengan pengecekan fungsi & keaslian menyeluruh.</p>
            </div>
        </div>
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fa-solid fa-arrows-rotate"></i>
            </div>
            <div>
                <h3>Tukar Tambah Mudah</h3>
                <p>Upgrade perangkat lama Anda dengan proses estimasi cepat dan transparan.</p>
            </div>
        </div>
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <h3>Konsultasi Langsung</h3>
                <p>Tanya stok, kondisi unit, hingga pemesanan langsung lewat WhatsApp.</p>
            </div>
        </div>
        <div class="highlight-card">
            <div class="highlight-icon">
                <i class="fa-solid fa-award"></i>
            </div>
            <div>
                <h3>Garansi Terpercaya</h3>
                <p>Dukungan purna jual resmi untuk kenyamanan belanja Anda.</p>
            </div>
        </div>
    </section>

    @include('public.layouts.kategori.kategori')
    @include('public.layouts.produk.index')

    {{-- BANNER PROMO TUKAR TAMBAH --}}
    <section class="tradein-banner">
        <div class="tradein-banner-content">
            <span class="tradein-eyebrow">JPHONE TRADE IN</span>
            <h2>Punya Perangkat Lama? Tukar Tambah Aja.</h2>
            <p>
                Dapatkan penawaran harga terbaik untuk perangkat Apple lama Anda dan bawa pulang
                unit impian tanpa ribet. Ajukan secara online hanya dalam beberapa menit.
            </p>
            <div class="tradein-banner-actions">
                <a href="{{ route('tukartambah.index') }}" class="tradein-cta-btn">
                    Ajukan Tukar Tambah
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="#produk-section" class="tradein-secondary-btn">
                    Lihat Katalog
                </a>
            </div>
        </div>
        <div class="tradein-banner-visual">
            <img src="{{ asset('asset/ecosystem.png') }}" alt="Ekosistem Produk Apple JPhone" loading="lazy">
        </div>
    </section>

    {{-- CARA BELANJA --}}
    <section class="steps-section">
        <div class="steps-header">
            <span class="kategori-eyebrow">CARA BELANJA</span>
            <h2 class="kategori-title">Belanja Praktis dalam 3 Langkah</h2>
            <p class="kategori-subtitle">Proses cepat, aman, dan langsung terhubung dengan admin JPhone.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <span class="step-number">01</span>
                <h3>Pilih Produk Favorit</h3>
                <p>Cari perangkat yang Anda inginkan berdasarkan kategori atau kata kunci, lalu klik tombol Detail.</p>
            </div>
            <div class="step-card">
                <span class="step-number">02</span>
                <h3>Masuk ke Akun JPhone</h3>
                <p>Login atau buat akun singkat untuk memverifikasi data pembeli sebelum melanjutkan transaksi.</p>
            </div>
            <div class="step-card">
                <span class="step-number">03</span>
                <h3>Konfirmasi via WhatsApp</h3>
                <p>Klik tombol Beli pada halaman detail untuk langsung terhubung ke admin WhatsApp JPhone.</p>
            </div>
        </div>
    </section>
@endsection
