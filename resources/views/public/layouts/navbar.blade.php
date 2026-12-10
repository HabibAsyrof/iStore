<nav>
    <div class="lapisansatu">
        <div class="atas">
            <a href="{{ route('home') }}" class="brand text-decoration-none">
                <h1>JPhone</h1>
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
                <a href="{{ route('tukartambah.index') }}">Tukar Tambah</a>
            </div>
            @auth
                <div class="navbar-user-actions">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="navbar-user-pill" title="Dashboard Admin">
                            <i class="fa-regular fa-user"></i>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <span class="navbar-user-pill">
                            <i class="fa-regular fa-user"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </span>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="navbar-logout-form">
                        @csrf
                        <button type="submit" class="navbar-logout-btn" title="Keluar" aria-label="Keluar">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="user"
                    title="Login"
                    aria-label="Login">
                    <i class="fa-regular fa-user"></i>
                </a>
            @endauth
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
