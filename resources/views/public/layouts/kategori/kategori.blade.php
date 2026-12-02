<section class="kategori-section">
    <div class="kategori-header">
        <div>
            <span class="kategori-eyebrow">JELAJAHI PRODUK</span>
            <h2 class="kategori-title">Kategori Pilihan</h2>
            <p class="kategori-subtitle">Temukan perangkat dan aksesori Apple sesuai kebutuhan Anda.</p>
        </div>
    </div>

    @if ($kategori->isNotEmpty())
        <div class="kategori-grid">
            @foreach ($kategori as $item)
                <a href="{{ route('home', ['kategori' => $item->kategori_hp]) }}#produk-section"
                    class="kategori-card {{ ($selectedKategori ?? '') === $item->kategori_hp ? 'is-active' : '' }}">
                    <div class="kategori-image-wrap">
                        @if ($item->image)
                            <img
                                src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $item->kategori_hp }}"
                                loading="lazy"
                            >
                        @else
                            <div class="kategori-image-fallback">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                        @endif
                    </div>
                    <div class="kategori-card-footer">
                        <span class="kategori-name">{{ $item->kategori_hp }}</span>
                        <span class="kategori-arrow" aria-hidden="true">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="kategori-empty">
            <i class="fa-regular fa-folder-open"></i>
            <p>Belum ada kategori yang tersedia saat ini.</p>
        </div>
    @endif
</section>
