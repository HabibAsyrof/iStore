@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Edit Produk</h3>
        <p>
            Perbarui foto, nama, kategori, harga, dan deskripsi produk JPhone.
        </p>
    </div>

    {{-- EDIT CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">
            <div>
                <h5>Form Edit Produk</h5>
                <small>Ubah informasi produk sesuai kebutuhan</small>
            </div>

            <div class="iklan-header-actions">
                <a href="{{ route('produk.index') }}" class="btn-back-iklan">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        @include('admin.product._form', [
            'action' => route('produk.update', $produk->id),
            'produk' => $produk,
            'kategoris' => $kategoris,
            'submitLabel' => 'Simpan Perubahan',
        ])

    </div>

</div>

@endsection
