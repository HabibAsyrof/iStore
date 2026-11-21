 @extends('dashboard.layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            {{-- Header --}}
            <div class="mb-4">
                <h3 class="fw-bold mb-1">Tambah User</h3>
                <p class="text-muted mb-0">Silakan lengkapi formulir untuk menambahkan user baru.</p>
            </div>

            {{-- Form Card --}}
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                placeholder="Masukkan nama lengkap"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>

                        {{-- Phone Number --}}
                        <div class="mb-3">
                            <label for="phone_number" class="form-label fw-semibold">
                                Nomor Telepon
                            </label>
                            <input
                                type="tel"
                                name="phone_number"
                                id="phone_number"
                                class="form-control"
                                placeholder="Contoh: 081234567890"
                                value="{{ old('phone_number') }}"
                                required
                            >
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                placeholder="contoh@email.com"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">
                                Password
                            </label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                            >
                            <small class="text-muted">
                                Gunakan password yang kuat dan mudah dikelola.
                            </small>
                        </div>

                        <hr class="text-muted">

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.index') }}" class="btn btn-light border px-4">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-1"></i>
                                Simpan User
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection