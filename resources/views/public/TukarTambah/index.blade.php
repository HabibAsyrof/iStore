
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tukar Tambah | JPhone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tukarTambah.css') }}">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            J<span>Phone</span>.
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link" href="{{ route('home') }}#produk-section">Produk</a>
                <a class="nav-link active fw-bold" href="{{ route('tukartambah.index') }}">
                    Tukar Tambah
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="tag">JPhone Trade In</div>

    <h1>Upgrade iPhone kamu.</h1>

    <p>
        Tukarkan iPhone lama kamu dengan iPhone impian.
        Isi formulir berikut untuk mengajukan proses tukar tambah
        bersama JPhone.
    </p>
</section>

<!-- FORM -->
<div class="form-container">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <strong class="d-block mb-1">Periksa kembali input Anda:</strong>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tukartambah.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- DATA PELANGGAN -->
        <div class="form-card">
            <h5 class="section-title">
                <span class="section-number">1</span>
                Data Pelanggan
            </h5>

            <p class="section-desc">
                Masukkan informasi kontak kamu.
            </p>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama"
                        class="form-control"
                        placeholder="Nama lengkap kamu"
                        value="{{ old('nama') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="tel" name="no_whatsapp"
                        class="form-control"
                        placeholder="08xxxxxxxxxx"
                        value="{{ old('no_whatsapp') }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Email (Opsional)</label>
                    <input type="email" name="email"
                        class="form-control"
                        placeholder="email@example.com"
                        value="{{ old('email') }}">
                </div>

            </div>
        </div>

        <!-- IPHONE LAMA -->
        <div class="form-card">
            <h5 class="section-title">
                <span class="section-number">2</span>
                Informasi iPhone Lama
            </h5>

            <p class="section-desc">
                Berikan informasi mengenai perangkat yang ingin kamu tukarkan.
            </p>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Model iPhone</label>
                    <select name="model_lama" class="form-select" required>
                        <option value="">Pilih Model iPhone</option>
                        @foreach([
                            'iPhone 11', 'iPhone 11 Pro', 'iPhone 11 Pro Max',
                            'iPhone 12', 'iPhone 12 Pro', 'iPhone 12 Pro Max',
                            'iPhone 13', 'iPhone 13 Pro', 'iPhone 13 Pro Max',
                            'iPhone 14', 'iPhone 14 Pro', 'iPhone 14 Pro Max',
                            'iPhone 15', 'iPhone 15 Pro', 'iPhone 15 Pro Max',
                            'iPhone 16', 'iPhone 16 Pro', 'iPhone 16 Pro Max',
                            'iPhone 17', 'Lainnya'
                        ] as $model)
                            <option value="{{ $model }}"
                                {{ old('model_lama') == $model ? 'selected' : '' }}>
                                {{ $model }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kapasitas Penyimpanan</label>
                    <select name="storage" class="form-select" required>
                        <option value="">Pilih Storage</option>
                        <option>64 GB</option>
                        <option>128 GB</option>
                        <option>256 GB</option>
                        <option>512 GB</option>
                        <option>1 TB</option>
                        <option>2 TB</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Battery Health (%)</label>
                    <input type="number" name="battery_health"
                        class="form-control"
                        placeholder="Contoh: 85"
                        min="0" max="100" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Warna iPhone</label>
                    <input type="text" name="warna"
                        class="form-control"
                        placeholder="Contoh: Midnight, Black, Blue">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kondisi Fisik</label>
                    <select name="kondisi_fisik" class="form-select" required>
                        <option value="">Pilih Kondisi</option>
                        <option value="Sangat Baik">Sangat Baik (Mulus)</option>
                        <option value="Baik">Baik (Lecet Ringan)</option>
                        <option value="Cukup">Cukup (Lecet / Minus)</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelengkapan</label>
                    <select name="kelengkapan" class="form-select" required>
                        <option value="">Pilih Kelengkapan</option>
                        <option value="Lengkap">Lengkap (Box dan Aksesori)</option>
                        <option value="Unit Saja">Unit Saja</option>
                        <option value="Sebagian">Sebagian</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Kondisi Fungsi Perangkat</label>
                    <textarea name="kondisi_fungsi"
                        class="form-control" rows="3"
                        placeholder="Contoh: Face ID normal, kamera normal, layar tidak ada kendala..."></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Foto iPhone Lama</label>

                    <label class="upload-box d-block">
                        <i class="fa-solid fa-cloud-arrow-up d-block"></i>
                        <strong>Upload Foto iPhone</strong>
                        <p>Klik untuk memilih foto perangkat</p>
                        <p>Format JPG, PNG, maksimal 5 MB</p>

                        <input type="file" name="foto_iphone[]"
                            class="d-none" accept="image/jpeg,image/png"
                            multiple>
                    </label>
                </div>

            </div>
        </div>

        <!-- IPHONE BARU -->
        <div class="form-card">
            <h5 class="section-title">
                <span class="section-number">3</span>
                iPhone yang Diinginkan
            </h5>

            <p class="section-desc">
                Pilih perangkat yang ingin kamu dapatkan.
            </p>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Model iPhone Tujuan</label>
                    <select name="model_tujuan" class="form-select" required>
                        <option value="">Pilih iPhone</option>
                        @foreach([
                            'iPhone 13', 'iPhone 14', 'iPhone 15',
                            'iPhone 15 Pro', 'iPhone 15 Pro Max',
                            'iPhone 16', 'iPhone 16 Pro', 'iPhone 16 Pro Max',
                            'iPhone 17', 'iPhone 17 Pro', 'iPhone 17 Pro Max'
                        ] as $model)
                            <option value="{{ $model }}"
                                {{ old('model_tujuan') == $model ? 'selected' : '' }}>
                                {{ $model }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Storage yang Diinginkan</label>
                    <select name="storage_tujuan" class="form-select" required>
                        <option value="">Pilih Storage</option>
                        <option>128 GB</option>
                        <option>256 GB</option>
                        <option>512 GB</option>
                        <option>1 TB</option>
                    </select>
                </div>

            </div>
        </div>

        <!-- CATATAN -->
        <div class="form-card">
            <h5 class="section-title">
                <span class="section-number">4</span>
                Informasi Tambahan
            </h5>

            <p class="section-desc">
                Ada informasi lain yang ingin disampaikan?
            </p>

            <textarea name="catatan" class="form-control"
                rows="4"
                placeholder="Tuliskan catatan tambahan di sini...">{{ old('catatan') }}</textarea>
        </div>

        <!-- INFO -->
        <div class="info-box mb-4">
            <i class="fa-solid fa-circle-info me-2"></i>
            Pengajuan tukar tambah akan diperiksa oleh tim JPhone.
            Harga perangkat lama ditentukan berdasarkan kondisi fisik,
            fungsi, dan hasil pemeriksaan perangkat.
        </div>

        <!-- SUBMIT -->
        <div class="text-center">
            <button type="submit" class="btn btn-submit">
                Kirim Pengajuan
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>

            <p class="text-muted mt-3" style="font-size:12px;">
                Dengan mengirim formulir, kamu menyetujui proses pemeriksaan
                perangkat oleh JPhone.
            </p>
        </div>

    </form>
</div>

<footer>
    © {{ date('Y') }} JPhone. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
