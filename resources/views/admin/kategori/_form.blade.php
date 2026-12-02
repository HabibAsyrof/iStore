@php
    $isEdit = isset($kategori);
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

        {{-- NAMA KATEGORI --}}
        <div class="mb-4">
            <label for="kategori_hp" class="form-label iklan-form-label">
                Nama Kategori
            </label>
            <input
                type="text"
                name="kategori_hp"
                id="kategori_hp"
                maxlength="100"
                value="{{ old('kategori_hp', $kategori->kategori_hp ?? '') }}"
                class="form-control @error('kategori_hp') is-invalid @enderror"
                placeholder="Contoh: iPhone, iPad, MacBook..."
                required
            >
            <div class="form-text">
                Maksimal 100 karakter.
            </div>
            @error('kategori_hp')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- PREVIEW GAMBAR --}}
        <div class="mb-4">
            <label class="form-label iklan-form-label">
                {{ $isEdit ? 'Gambar Saat Ini' : 'Preview Gambar' }}
            </label>
            <div class="iklan-preview-box">
                <img
                    id="image-preview"
                    src="{{ $isEdit && $kategori->image ? asset('storage/' . $kategori->image) : '' }}"
                    alt="Preview Gambar Kategori"
                    class="iklan-preview-image {{ $isEdit && $kategori->image ? '' : 'd-none' }}"
                >
                <div
                    id="image-preview-empty"
                    class="iklan-preview-empty {{ $isEdit && $kategori->image ? 'd-none' : '' }}"
                >
                    <i class="fas fa-image fa-2x"></i>
                    <span>{{ $isEdit ? 'Belum ada gambar' : 'Preview gambar akan tampil di sini' }}</span>
                </div>
            </div>
        </div>

        {{-- INPUT GAMBAR --}}
        <div class="mb-4">
            <label for="image" class="form-label iklan-form-label">
                {{ $isEdit ? 'Ganti Gambar Kategori' : 'Gambar Kategori' }}
                @if ($isEdit)
                    <span class="text-muted fw-normal">(Opsional)</span>
                @endif
            </label>
            <input
                type="file"
                name="image"
                id="image"
                accept="image/*"
                class="form-control @error('image') is-invalid @enderror"
                {{ $isEdit ? '' : 'required' }}
            >
            <div class="form-text">
                @if ($isEdit)
                    Kosongkan jika tidak ingin mengganti gambar.
                @endif
                Format: JPG, PNG, GIF, WEBP (maks. 2 MB).
            </div>
            @error('image')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- SUBMIT ACTIONS --}}
        <div class="iklan-form-actions">
            <a href="{{ route('kategori.index') }}" class="btn-cancel-iklan">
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
    document.getElementById('image')?.addEventListener('change', function (event) {
        const file = event.target.files?.[0];
        const preview = document.getElementById('image-preview');
        const emptyState = document.getElementById('image-preview-empty');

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
