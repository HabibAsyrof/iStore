
@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Manajemen Iklan</h3>
        <p>
            Kelola gambar dan deskripsi iklan yang ditampilkan kepada pengguna.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- IKLAN CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">

            <div>
                <h5>Daftar Iklan</h5>
                <small>Informasi seluruh iklan</small>
            </div>

            <div class="iklan-header-actions">

                <span class="iklan-count">
                    {{ $iklan->count() }} Iklan
                </span>

                {{-- TAMBAH IKLAN --}}
                <a href="{{ route('iklan.create') }}" class="btn-add-iklan">
                    <i class="fas fa-plus"></i>
                    Tambah Iklan
                </a>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th width="150">Gambar</th>
                        <th>Deskripsi</th>
                        <th width="200" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($iklan as $item)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                <span class="number-badge">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            {{-- GAMBAR --}}
                            <td>
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="Gambar Iklan"
                                    class="iklan-image"
                                >
                            </td>

                            {{-- DESKRIPSI --}}
                            <td>
                                <div class="iklan-description">
                                    {{ $item->deskripsi }}
                                </div>
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <div class="iklan-actions">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('iklan.edit', $item->id) }}"
                                        class="btn-action btn-edit"
                                    >
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('iklan.destroy', $item->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus iklan ini?')"
                                        >
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        {{-- EMPTY STATE --}}
                        <tr>
                            <td colspan="4" class="empty-state">

                                <i class="fas fa-image fa-3x"></i>

                                <h6>Belum Ada Iklan</h6>

                                <p>
                                    Belum ada data iklan yang tersedia.
                                    Silakan tambahkan iklan terlebih dahulu.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
