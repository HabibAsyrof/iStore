@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Manajemen Produk</h3>
        <p>
            Kelola daftar produk, kategori, harga, foto, dan deskripsi produk JPhone.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- PRODUK CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">

            <div>
                <h5>Daftar Produk</h5>
                <small>Informasi seluruh produk</small>
            </div>

            <div class="iklan-header-actions">

                <span class="iklan-count">
                    {{ $produk->count() }} Produk
                </span>

                {{-- TAMBAH PRODUK --}}
                <a href="{{ route('produk.create') }}" class="btn-add-iklan">
                    <i class="fas fa-plus"></i>
                    Tambah Produk
                </a>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th width="70">No</th>
                        <th width="130">Gambar</th>
                        <th>Nama Produk</th>
                        <th width="150">Kategori</th>
                        <th width="160">Harga</th>
                        <th>Deskripsi</th>
                        <th width="200" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($produk as $item)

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
                                    alt="{{ $item->nama_produk }}"
                                    class="iklan-image"
                                >
                            </td>

                            {{-- NAMA PRODUK --}}
                            <td>
                                <strong>{{ $item->nama_produk }}</strong>
                            </td>

                            {{-- KATEGORI --}}
                            <td>
                                <span class="iklan-count">
                                    {{ $item->kategori?->kategori_hp ?? 'Tanpa Kategori' }}
                                </span>
                            </td>

                            {{-- HARGA --}}
                            <td>
                                <strong>Rp {{ number_format((int) $item->harga, 0, ',', '.') }}</strong>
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
                                        href="{{ route('produk.edit', $item->id) }}"
                                        class="btn-action btn-edit"
                                    >
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('produk.destroy', $item->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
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
                            <td colspan="7" class="empty-state">

                                <i class="fas fa-box-open fa-3x"></i>

                                <h6>Belum Ada Produk</h6>

                                <p>
                                    Belum ada data produk yang tersedia.
                                    Silakan tambahkan produk terlebih dahulu.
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
