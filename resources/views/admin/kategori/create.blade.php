@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Tambah Kategori</h3>
        <p>
            Tambahkan nama dan gambar kategori baru yang akan ditampilkan kepada pengguna.
        </p>
    </div>

    {{-- CREATE CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">
            <div>
                <h5>Form Tambah Kategori</h5>
                <small>Lengkapi informasi kategori baru</small>
            </div>

            <div class="iklan-header-actions">
                <a href="{{ route('kategori.index') }}" class="btn-back-iklan">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        @include('admin.kategori._form', [
            'action' => route('kategori.store'),
            'submitLabel' => 'Simpan Kategori',
        ])

    </div>

</div>

@endsection
