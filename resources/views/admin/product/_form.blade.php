@php
    $isEdit = isset($produk);
@endphp

<div class="iklan-form-body">
    <form
        action="{{ $action }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-4 mb-4">
            {{-- NAMA PRODUK --}}
            <div class="col-md-6">
                <label for="nama_produk" class="form-label iklan-form-label">
                    Nama Produk
                </label>
                <input
                    type="text"
                    name="nama_produk"
                    id="nama_produk"
                    maxlength="255"
                    value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
                    class="form-control @error('nama_produk') is-invalid @enderror"
                    placeholder="Contoh: iPhone 16 Pro Max"
                    required
                >
                @error('nama_produk')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- KATEGORI --}}
            <div class="col-md-3">
                <label for="kategori_id" class="form-label iklan-form-label">
                    Kategori <span class="text-muted fw-normal">(Opsional)</span>
                </label>
                <select
                    name="kategori_id"
                    id="kategori_id"
                    class="form-select @error('kategori_id') is-invalid @enderror"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kat)
                        <option
                            value="{{ $kat->id }}"
                            @selected((string) old('kategori_id', $produk->kategori_id ?? '') === (string) $kat->id)
                        >
                            {{ $kat->kategori_hp }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- HARGA --}}
            <div class="col-md-3">
                <label for="harga" class="form-label iklan-form-label">
                    Harga (Rp)
                </label>
                <input
                    type="number"
                    name="harga"
                    id="harga"
                    min="0"
                    step="1"
                    value="{{ old('harga', $produk->harga ?? '') }}"
                    class="form-control @error('harga') is-invalid @enderror"
                    placeholder="Contoh: 18500000"
                    required
                >
                @error('harga')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        {{-- PREVIEW GAMBAR --}}
        <div class="mb-4">
            <label class="form-label iklan-form-label">
                {{ $isEdit ? 'Gambar Saat Ini' : 'Preview Gambar' }}
            </label>
            <div class="iklan-preview-box">
                <img
                    id="foto-preview"
                    src="{{ $isEdit && $produk->foto ? asset('storage/' . $produk->foto) : '' }}"
                    alt="Preview Gambar Produk"
                    class="iklan-preview-image {{ $isEdit && $produk->foto ? '' : 'd-none' }}"
                >
                <div
                    id="foto-preview-empty"
                    class="iklan-preview-empty {{ $isEdit && $produk->foto ? 'd-none' : '' }}"
                >
                    <i class="fas fa-image fa-2x"></i>
                    <span>{{ $isEdit ? 'Belum ada gambar' : 'Preview gambar akan tampil di sini' }}</span>
                </div>
            </div>
        </div>

        {{-- INPUT FOTO --}}
        <div class="mb-4">
            <label for="foto" class="form-label iklan-form-label">
                {{ $isEdit ? 'Ganti Foto Produk' : 'Foto Produk' }}
                @if ($isEdit)
                    <span class="text-muted fw-normal">(Opsional)</span>
                @endif
            </label>
            <input
                type="file"
                name="foto"
                id="foto"
                accept="image/*"
                class="form-control @error('foto') is-invalid @enderror"
                {{ $isEdit ? '' : 'required' }}
            >
            <div class="form-text">
                @if ($isEdit)
                    Kosongkan jika tidak ingin mengganti gambar.
                @endif
                Format: JPG, PNG, GIF, WEBP (maks. 2 MB).
            </div>
            @error('foto')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- INPUT DESKRIPSI --}}
        <div class="mb-4">
            <label for="deskripsi" class="form-label iklan-form-label">
                Deskripsi Produk
            </label>
            <textarea
                name="deskripsi"
                id="deskripsi"
                rows="4"
                maxlength="1000"
                class="form-control @error('deskripsi') is-invalid @enderror"
                placeholder="Masukkan spesifikasi singkat atau deskripsi produk..."
                required
            >{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
            <div class="form-text">
                Maksimal 255 karakter.
            </div>
            @error('deskripsi')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- SUBMIT ACTIONS --}}
        <div class="iklan-form-actions">
            <a href="{{ route('produk.index') }}" class="btn-cancel-iklan">
                Batal
            </a>
            <button type="submit" class="btn-save-iklan">
                <i class="fas fa-save"></i>
                {{ $submitLabel }}
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('foto')?.addEventListener('change', function (event) {
        const file = event.target.files?.[0];
        const preview = document.getElementById('foto-preview');
        const emptyState = document.getElementById('foto-preview-empty');

        if (!file || !preview) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            emptyState?.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
