<nav>
    <div class="lapisansatu">
        <div class="atas">
            <a href="{{ route('home') }}" class="brand text-decoration-none">
                <h1>iStore</h1>
                <img src="{{ asset('asset/logo.png') }}" alt="Logo">
            </a>
            <div class="search">
                <form action="{{ route('products.index') }}#produk-section" method="GET" class="search-form">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    @if (!empty($selectedKategori))
                        <input type="hidden" name="kategori" value="{{ $selectedKategori }}">
                    @endif
                    <input type="text" name="search" placeholder="Cari iPhone, iPad, MacBook..."
                        value="{{ $search ?? request('search') }}">
                    <button type="submit">Cari</button>
                </form>
            </div>
            <div class="tukarTambah">
                <i class="fa-regular fa-circle-up"></i>
                <p>Tukar & Tambah</p>
            </div>
            <a href="{{ auth()->check() ? route('admin.index') : route('login') }}"
                class="user"
                title="{{ auth()->check() ? 'Dashboard Admin' : 'Login Admin' }}"
                aria-label="{{ auth()->check() ? 'Dashboard Admin' : 'Login Admin' }}">
                <i class="fa-regular fa-user"></i>
            </a>
        </div>
        <div class="product">
            <ul>
                @if (isset($kategori) && $kategori->isNotEmpty())
                    @foreach ($kategori as $navItem)
                        <li>
                            <a href="{{ route('home', ['kategori' => $navItem->kategori_hp]) }}#produk-section"
                                class="{{ ($selectedKategori ?? '') === $navItem->kategori_hp ? 'is-active' : '' }}">
                                {{ $navItem->kategori_hp }}
                            </a>
                        </li>
                    @endforeach
                @else
                    <li><a href="{{ route('home', ['kategori' => 'iPhone']) }}#produk-section" class="{{ ($selectedKategori ?? '') === 'iPhone' ? 'is-active' : '' }}">iPhone</a></li>
                    <li><a href="{{ route('home', ['kategori' => 'Macbook']) }}#produk-section" class="{{ ($selectedKategori ?? '') === 'Macbook' ? 'is-active' : '' }}">Macbook</a></li>
                    <li><a href="{{ route('home', ['kategori' => 'iWatch']) }}#produk-section" class="{{ ($selectedKategori ?? '') === 'iWatch' ? 'is-active' : '' }}">iWatch</a></li>
                    <li><a href="{{ route('home', ['kategori' => 'Accesoris']) }}#produk-section" class="{{ ($selectedKategori ?? '') === 'Accesoris' ? 'is-active' : '' }}">Accesoris</a></li>
                    <li><a href="{{ route('home', ['kategori' => 'iPad']) }}#produk-section" class="{{ ($selectedKategori ?? '') === 'iPad' ? 'is-active' : '' }}">iPad</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>
