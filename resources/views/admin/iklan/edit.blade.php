@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Edit Iklan</h3>
        <p>
            Perbarui gambar dan deskripsi iklan yang ditampilkan kepada pengguna.
        </p>
    </div>

    {{-- EDIT CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">
            <div>
                <h5>Form Edit Iklan</h5>
                <small>Ubah informasi iklan sesuai kebutuhan</small>
            </div>

            <div class="iklan-header-actions">
                <a href="{{ route('iklan.index') }}" class="btn-back-iklan">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        @include('admin.iklan._form', [
            'action' => route('iklan.update', $iklan->id),
            'iklan' => $iklan,
            'submitLabel' => 'Simpan Perubahan',
        ])

    </div>

</div>

@endsection
