@extends('admin.layouts.app')

@section('content')
    <main>
        <div class="welcome-container">
        <div class="welcome-content">
            <div class="welcome-icon">
                <i class="bi bi-person-workspace"></i>
            </div>

            <span class="welcome-label">ADMIN DASHBOARD</span>

            <h1>Selamat Datang, Admin!</h1>

            <p>
                Selamat datang di halaman dashboard admin iStore.
                Kelola produk, kategori, dan data lainnya
                dengan mudah melalui halaman ini.
            </p>

            <div class="welcome-info">
                <div>
                    <i class="bi bi-shield-check"></i>
                    Sistem Manajemen iStore
                </div>
                <div>
                    <i class="bi bi-clock"></i>
                    Selamat Bekerja!
                </div>
            </div>
        </div>

        <div class="welcome-image">
            <i class="bi bi-apple"></i>
        </div>
    </div>
    </main>
@endsection