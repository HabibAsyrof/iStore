@php
    $isEdit = isset($iklan);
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

        {{-- PREVIEW GAMBAR --}}
        <div class="mb-4">
            <label class="form-label iklan-form-label">
                {{ $isEdit ? 'Gambar Saat Ini' : 'Preview Gambar' }}
            </label>
            <div class="iklan-preview-box">
                <img
                    id="foto-preview"
                    src="{{ $isEdit && $iklan->foto ? asset('storage/' . $iklan->foto) : '' }}"
                    alt="Preview Gambar Iklan"
                    class="iklan-preview-image {{ $isEdit && $iklan->foto ? '' : 'd-none' }}"
                >
                <div
                    id="foto-preview-empty"
                    class="iklan-preview-empty {{ $isEdit && $iklan->foto ? 'd-none' : '' }}"
                >
                    <i class="fas fa-image fa-2x"></i>
                    <span>{{ $isEdit ? 'Belum ada gambar' : 'Preview gambar akan tampil di sini' }}</span>
                </div>
            </div>
        </div>

        {{-- INPUT FOTO --}}
        <div class="mb-4">
            <label for="foto" class="form-label iklan-form-label">
                {{ $isEdit ? 'Ganti Gambar Iklan' : 'Gambar Iklan' }}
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
                Deskripsi Iklan
            </label>
            <textarea
                name="deskripsi"
                id="deskripsi"
                rows="4"
                maxlength="255"
                class="form-control @error('deskripsi') is-invalid @enderror"
                placeholder="Masukkan deskripsi iklan..."
                required
            >{{ old('deskripsi', $iklan->deskripsi ?? '') }}</textarea>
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
            <a href="{{ route('iklan.index') }}" class="btn-cancel-iklan">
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
