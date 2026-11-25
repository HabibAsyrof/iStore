@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Tambah Iklan</h3>
        <p>
            Tambahkan gambar dan deskripsi iklan baru yang akan ditampilkan kepada pengguna.
        </p>
    </div>

    {{-- CREATE CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">
            <div>
                <h5>Form Tambah Iklan</h5>
                <small>Lengkapi informasi iklan baru</small>
            </div>

            <div class="iklan-header-actions">
                <a href="{{ route('iklan.index') }}" class="btn-back-iklan">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        @include('admin.iklan._form', [
            'action' => route('iklan.store'),
            'submitLabel' => 'Simpan Iklan',
        ])

    </div>

</div>

@endsection
