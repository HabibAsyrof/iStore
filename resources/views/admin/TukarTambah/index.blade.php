@extends('admin.layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/iklan.css') }}">

<div class="iklan-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h3>Manajemen Tukar Tambah</h3>
        <p>
            Kelola pengajuan tukar tambah iPhone dari pelanggan dan perbarui status prosesnya.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TUKAR TAMBAH CARD --}}
    <div class="iklan-card">

        {{-- CARD HEADER --}}
        <div class="iklan-card-header">

            <div>
                <h5>Daftar Pengajuan Tukar Tambah</h5>
                <small>Data perangkat lama dan target iPhone yang diajukan pelanggan</small>
            </div>

            <div class="iklan-header-actions">
                <span class="iklan-count">
                    {{ $tukarTambahs->count() }} Pengajuan
                </span>
            </div>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th width="65">No</th>
                        <th width="210">Pelanggan</th>
                        <th>iPhone Lama</th>
                        <th width="190">iPhone Tujuan</th>
                        <th width="210">Status</th>
                        <th width="120" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($tukarTambahs as $item)
                        @php
                            $waNumber = preg_replace('/\D+/', '', (string) $item->no_whatsapp);
                            if (str_starts_with($waNumber, '0')) {
                                $waNumber = '62' . substr($waNumber, 1);
                            }
                            $badgeClass = match ($item->status) {
                                'Disetujui' => 'bg-success',
                                'Diproses' => 'bg-primary',
                                'Ditolak' => 'bg-danger',
                                default => 'bg-warning text-dark',
                            };
                        @endphp

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                <span class="number-badge">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            {{-- PELANGGAN --}}
                            <td>
                                <strong>{{ $item->nama }}</strong>
                                <div class="small text-muted mt-1">
                                    <a
                                        href="https://wa.me/{{ $waNumber }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-decoration-none text-success fw-semibold"
                                    >
                                        <i class="fa-brands fa-whatsapp me-1"></i>
                                        {{ $item->no_whatsapp }}
                                    </a>
                                </div>
                                @if ($item->email)
                                    <div class="small text-muted">{{ $item->email }}</div>
                                @endif
                                <div class="small text-muted mt-1">
                                    {{ $item->created_at?->format('d M Y, H:i') }}
                                </div>
                            </td>

                            {{-- IPHONE LAMA --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ $item->model_lama }} ({{ $item->storage }})
                                </div>
                                <div class="small text-muted mt-1">
                                    BH: <strong>{{ $item->battery_health }}%</strong>
                                    @if ($item->warna)
                                        &bull; Warna: {{ $item->warna }}
                                    @endif
                                </div>
                                <div class="small text-muted">
                                    Fisik: {{ $item->kondisi_fisik }} &bull; Kelengkapan: {{ $item->kelengkapan }}
                                </div>
                                @if ($item->kondisi_fungsi)
                                    <div class="small mt-1">{{ $item->kondisi_fungsi }}</div>
                                @endif
                                @if (is_array($item->foto_iphone) && count($item->foto_iphone) > 0)
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        @foreach ($item->foto_iphone as $foto)
                                            <a href="{{ asset('storage/' . $foto) }}" target="_blank" rel="noopener noreferrer">
                                                <img
                                                    src="{{ asset('storage/' . $foto) }}"
                                                    alt="Foto {{ $item->model_lama }}"
                                                    style="width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6;"
                                                >
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            {{-- IPHONE TUJUAN --}}
                            <td>
                                <div class="fw-semibold">{{ $item->model_tujuan }}</div>
                                <div class="small text-muted">Storage: {{ $item->storage_tujuan }}</div>
                                @if ($item->catatan)
                                    <div class="small mt-1 text-muted">
                                        Catatan: {{ $item->catatan }}
                                    </div>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="badge {{ $badgeClass }} mb-2">
                                    {{ $item->status }}
                                </span>
                                <form
                                    action="{{ route('admin.tukartambah.status', $item->id) }}"
                                    method="POST"
                                    class="d-flex gap-2 align-items-center"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        @foreach (['Menunggu', 'Diproses', 'Disetujui', 'Ditolak'] as $statusOption)
                                            <option value="{{ $statusOption }}" @selected($item->status === $statusOption)>
                                                {{ $statusOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        Simpan
                                    </button>
                                </form>
                            </td>

                            {{-- ACTION --}}
                            <td>
                                <div class="iklan-actions">
                                    <form
                                        action="{{ route('admin.tukartambah.destroy', $item->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-delete"
                                            onclick="return confirm('Yakin ingin menghapus pengajuan tukar tambah ini?')"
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
                            <td colspan="6" class="empty-state">

                                <i class="fas fa-arrows-rotate fa-3x"></i>

                                <h6>Belum Ada Pengajuan Tukar Tambah</h6>

                                <p>
                                    Belum ada data pengajuan tukar tambah dari pelanggan saat ini.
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
