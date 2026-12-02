@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Edit Kategori</h3>
        <p>
            Perbarui nama dan gambar kategori yang ditampilkan kepada pengguna.
        </p>
    </div>

    {{-- EDIT CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">
            <div>
                <h5>Form Edit Kategori</h5>
                <small>Ubah informasi kategori sesuai kebutuhan</small>
            </div>

            <div class="iklan-header-actions">
                <a href="{{ route('kategori.index') }}" class="btn-back-iklan">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        @include('admin.kategori._form', [
            'action' => route('kategori.update', $kategori->id),
            'kategori' => $kategori,
            'submitLabel' => 'Simpan Perubahan',
        ])

    </div>

</div>

@endsection
