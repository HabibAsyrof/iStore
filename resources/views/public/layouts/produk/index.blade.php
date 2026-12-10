<section class="produk-section" id="produk-section">
    <div class="produk-header">
        <div>
            <span class="kategori-eyebrow">KATALOG TERBARU</span>
            <h2 class="kategori-title">Produk JPhone</h2>
            <p class="kategori-subtitle">
                @if (!empty($selectedKategori) || !empty($search))
                    Menampilkan hasil
                    @if (!empty($selectedKategori))
                        untuk kategori <strong>{{ $selectedKategori }}</strong>
                    @endif
                    @if (!empty($search))
                        dengan kata kunci <strong>"{{ $search }}"</strong>
                    @endif
                @else
                    Koleksi produk Apple terbaik dengan garansi resmi dan kualitas terjamin.
                @endif
            </p>
        </div>

        @if (!empty($selectedKategori) || !empty($search))
            <a href="{{ route('home') }}#produk-section" class="produk-reset-btn">
                <i class="fa-solid fa-rotate-left"></i>
                Reset Filter
            </a>
        @endif
    </div>

    @if ($produk->isNotEmpty())
        <div class="produk-grid">
            @foreach ($produk as $item)
                <article class="produk-card">
                    <div class="produk-image-wrap">
                        @if ($item->kategori)
                            <span class="produk-category-pill">{{ $item->kategori->kategori_hp }}</span>
                        @endif
                        @if ($item->foto)
                            <img
                                src="{{ asset('storage/' . $item->foto) }}"
                                alt="{{ $item->nama_produk }}"
                                loading="lazy"
                            >
                        @else
                            <div class="kategori-image-fallback">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                        @endif
                    </div>

                    <div class="produk-body">
                        <h3 class="produk-name">{{ $item->nama_produk }}</h3>
                        <p class="produk-desc">{{ $item->deskripsi }}</p>
                        <div class="produk-footer">
                            <span class="produk-price">
                                Rp {{ number_format((int) $item->harga, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('products.show', $item) }}" class="produk-detail-btn">
                                Detail
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="kategori-empty">
            <i class="fa-solid fa-box-open"></i>
            <p>
                @if (!empty($selectedKategori) || !empty($search))
                    Produk yang sesuai dengan filter tidak ditemukan.
                @else
                    Belum ada produk yang tersedia saat ini.
                @endif
            </p>
        </div>
    @endif
</section>
