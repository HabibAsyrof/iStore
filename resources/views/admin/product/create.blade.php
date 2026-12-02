@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Tambah Produk</h3>
        <p>
            Tambahkan foto, nama, kategori, harga, dan deskripsi produk baru.
        </p>
    </div>

    {{-- CREATE CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">
            <div>
                <h5>Form Tambah Produk</h5>
                <small>Lengkapi informasi produk baru</small>
            </div>

            <div class="iklan-header-actions">
                <a href="{{ route('produk.index') }}" class="btn-back-iklan">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        @include('admin.product._form', [
            'action' => route('produk.store'),
            'kategoris' => $kategoris,
            'submitLabel' => 'Simpan Produk',
        ])

    </div>

</div>

@endsection
