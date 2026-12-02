@extends('layouts.app')

@section('title', 'CORE — Computer Hardware Store')
@section('meta_description', 'Temukan laptop, komponen PC, monitor, dan aksesori komputer di CORE.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/core-home.css') }}">
@endpush

@section('content')
<div class="core-home">
    {{-- HERO SECTION --}}
    <section class="core-hero">
        <div class="container">
            <div class="row align-items-center g-4 core-hero-inner">
                <div class="col-12 col-lg-7">
                    <span class="core-eyebrow">
                        Computer Hardware Store
                    </span>

                    <h1 class="core-hero-title">
                        Welcome to
                        <span class="core-metal-text">CORE.</span>
                    </h1>

                    <p class="core-hero-description">
                        Temukan berbagai kebutuhan hardware komputer
                        untuk produktivitas, kuliah, dan gaming.
                        Pilih perangkat yang tepat untuk setup kamu.
                    </p>

                    <div class="core-hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="#produk" class="core-btn-primary">
                            Jelajahi Produk <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>

                        <a href="#kategori" class="core-btn-outline">
                            Lihat Kategori
                        </a>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="core-hero-visual">
                        <div class="core-visual-ring"></div>
                        <img
                            src="{{ asset('images/logo-core.png') }}"
                            alt="Logo CORE"
                            class="core-hero-logo"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TRUST & SERVICE STRIP --}}
    <section class="core-trust-bar" aria-label="Keunggulan Layanan CORE">
        <div class="container">
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="core-trust-item">
                        <span class="core-trust-icon" aria-hidden="true">
                            <i class="bi bi-shield-check"></i>
                        </span>
                        <div>
                            <strong class="d-block text-white">100% Produk Original</strong>
                            <span class="text-white-50 small">Garansi resmi distributor Indonesia</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="core-trust-item">
                        <span class="core-trust-icon" aria-hidden="true">
                            <i class="bi bi-cpu"></i>
                        </span>
                        <div>
                            <strong class="d-block text-white">Konsultasi & Rakit PC</strong>
                            <span class="text-white-50 small">Bantu cek kompatibilitas komponen</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="core-trust-item">
                        <span class="core-trust-icon" aria-hidden="true">
                            <i class="bi bi-box-seam"></i>
                        </span>
                        <div>
                            <strong class="d-block text-white">Pengiriman & Pickup Toko</strong>
                            <span class="text-white-50 small">Packing aman atau ambil di toko Depok</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATEGORY SECTION --}}
    <section class="core-category-section core-section" id="kategori">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="core-section-kicker">Explore CORE</span>
                    <h2 class="core-section-heading">Belanja Berdasarkan Kategori</h2>
                    <p class="core-section-description">
                        Temukan perangkat sesuai kebutuhanmu.
                    </p>
                </div>

                <a href="#produk" class="core-reset-link">
                    Lihat semua produk <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="row g-3">
                @forelse ($categories as $category)
                    <div class="col-6 col-lg-3">
                        <a
                            href="{{ route('home', ['category' => $category->slug]) }}#produk"
                            class="core-category-card"
                        >
                            <div class="core-category-icon" aria-hidden="true">
                                @if (str_contains(strtolower($category->name), 'laptop'))
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="5" y="4" width="14" height="13" rx="1.5"/>
                                        <path d="M2.5 20h19l-2-3H4.5l-2 3Z"/>
                                    </svg>
                                @elseif (str_contains(strtolower($category->name), 'monitor'))
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="4" width="18" height="13" rx="1.5"/>
                                        <path d="M12 17v3m-4 0h8"/>
                                    </svg>
                                @elseif (str_contains(strtolower($category->name), 'komponen'))
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                                        <rect x="8" y="8" width="8" height="8" rx="1"/>
                                        <path d="M9 1v3m6-3v3M9 20v3m6-3v3M1 9h3m-3 6h3m16-6h3m-3 6h3"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="7" width="18" height="12" rx="2"/>
                                        <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2M7 12h.01M11 12h.01M15 12h.01M19 12h.01"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="flex-grow-1 min-w-0">
                                <h3 class="core-category-name text-truncate">
                                    {{ $category->name }}
                                </h3>

                                <span class="core-category-count">
                                    {{ $category->products_count ?? 0 }} Produk
                                </span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="core-empty-state">
                            <p class="mb-0 text-secondary">
                                Belum ada kategori produk.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PRODUCT SECTION --}}
    <section class="core-section bg-white" id="produk">
        <div class="container">
            <div class="mb-4">
                <span class="core-section-kicker">Discover your next upgrade</span>
                <h2 class="core-section-heading">Produk Unggulan</h2>
                <p class="core-section-description">
                    Berbagai kebutuhan hardware komputer dalam satu tempat ({{ $products->count() }} produk).
                </p>
            </div>

            {{-- Search and filters --}}
            <form
                action="{{ route('home') }}#produk"
                method="GET"
                class="core-filter-panel row g-3 mb-4"
            >
                <div class="col-12 col-md-5">
                    <label for="core-search" class="form-label small fw-semibold">
                        Cari produk
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-secondary">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </span>
                        <input
                            id="core-search"
                            type="search"
                            name="search"
                            class="form-control border-start-0"
                            placeholder="Laptop, monitor, keyboard..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <label for="core-category" class="form-label small fw-semibold">
                        Kategori
                    </label>
                    <select id="core-category" name="category" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->slug }}"
                                {{ request('category') === $category->slug ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="core-sort" class="form-label small fw-semibold">
                        Urutkan
                    </label>
                    <select id="core-sort" name="sort" class="form-select">
                        <option value="">Terbaru</option>
                        <option
                            value="price_asc"
                            {{ request('sort') === 'price_asc' ? 'selected' : '' }}
                        >
                            Harga termurah
                        </option>
                        <option
                            value="price_desc"
                            {{ request('sort') === 'price_desc' ? 'selected' : '' }}
                        >
                            Harga termahal
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex align-items-end">
                    <button type="submit" class="core-filter-button w-100">
                        Cari Produk
                    </button>
                </div>

                @if (request()->hasAny(['search', 'category', 'sort']))
                    <div class="col-12">
                        <a href="{{ route('home') }}#produk" class="core-reset-link">
                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Reset pencarian dan filter
                        </a>
                    </div>
                @endif
            </form>

            {{-- Product grid --}}
            <div class="row g-3 g-lg-4">
                @forelse ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="core-product-card">
                            <a href="{{ route('products.show', $product->slug) }}" class="core-product-image-wrap">
                                @if ($product->discount_active && $product->discount_percentage > 0)
                                    <span class="core-product-badge">
                                        Diskon
                                        {{ rtrim(rtrim(number_format($product->discount_percentage, 2, '.', ''), '0'), '.') }}%
                                    </span>
                                @endif

                                <img
                                    src="{{ $product->image_url ?: 'https://placehold.co/600x400/F0F2F5/59616D?text=CORE+Product' }}"
                                    class="core-product-image"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >
                            </a>

                            <div class="core-product-body">
                                <p class="core-product-category">
                                    {{ $product->category->name ?? 'Tanpa kategori' }}
                                </p>

                                <a href="{{ route('products.show', $product->slug) }}" class="core-product-title-link">
                                    <h3 class="core-product-name">
                                        {{ $product->name }}
                                    </h3>
                                </a>

                                <div class="mt-auto">
                                    @if ($product->discount_active && $product->discount_percentage > 0)
                                        <p class="core-product-old-price">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>

                                        <p class="core-product-price">
                                            Rp {{ number_format($product->discounted_price, 0, ',', '.') }}
                                        </p>
                                    @else
                                        <p class="core-product-price">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                    @endif

                                    @if ($product->stock > 0)
                                        <p class="core-stock mb-0">
                                            <span class="core-stock-dot"></span>
                                            Stok tersedia: {{ $product->stock }}
                                        </p>
                                    @else
                                        <p class="core-stock core-stock-out mb-0">
                                            <span class="core-stock-dot"></span>
                                            Stok habis
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="core-product-footer">
                                <a
                                    href="{{ route('products.show', $product->slug) }}"
                                    class="core-detail-button"
                                >
                                    Detail
                                </a>

                                <button
                                    type="button"
                                    class="core-cart-button js-add-to-cart"
                                    data-url="{{ route('cart.add', $product->id) }}"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}
                                    title="Tambah ke Keranjang"
                                >
                                    <i class="bi bi-cart-plus" aria-hidden="true"></i>
                                    <span class="d-none d-sm-inline">Keranjang</span>
                                </button>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="core-empty-state">
                            <h3 class="h5 fw-bold">Produk belum ditemukan</h3>
                            <p class="text-secondary mb-3">
                                Coba kata kunci atau filter yang berbeda.
                            </p>
                            <a href="{{ route('home') }}#produk" class="core-detail-button mx-auto" style="max-width: 220px;">
                                Tampilkan Semua Produk
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- STORE LOCATION --}}
    <section class="core-location core-section" id="lokasi">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-7">
                    <span class="core-section-kicker">Visit CORE</span>
                    <h2 class="core-section-heading">Temukan CORE Lebih Dekat</h2>
                    <p class="core-section-description mb-4">
                        Informasi lokasi dan layanan toko akan membantu kamu
                        menemukan kebutuhan hardware komputer.
                    </p>

                    <div class="d-flex flex-wrap gap-4 text-white-50 small">
                        <div>
                            <i class="bi bi-clock text-white me-1" aria-hidden="true"></i>
                            Senin – Sabtu, 09.00 – 20.00 WIB
                        </div>
                        <div>
                            <i class="bi bi-tools text-white me-1" aria-hidden="true"></i>
                            Konsultasi & Rakit PC
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="core-location-card">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="core-trust-icon" aria-hidden="true">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>

                            <div>
                                <h3 class="h6 fw-bold text-white mb-1">
                                    Alamat Toko CORE
                                </h3>

                                <p class="small text-white-50 mb-0">
                                    Jl. Margonda Raya No. 100, Pondok Cina,
                                    Kecamatan Beji, Kota Depok, Jawa Barat 16424
                                </p>
                            </div>
                        </div>

                        <a
                            href="https://maps.app.goo.gl/CqyiLS13sY4DoE8XA"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-light btn-sm fw-semibold w-100"
                        >
                            <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>
                            Petunjuk Arah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const toastEl = document.getElementById('coreToast');
    const toastBody = document.getElementById('coreToastBody');
    const toast = toastEl ? new bootstrap.Toast(toastEl, { delay: 2800 }) : null;

    document.querySelectorAll('.js-add-to-cart').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.dataset.url;
            const originalHtml = button.innerHTML;

            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    document.querySelectorAll('.js-cart-badge').forEach((badge) => {
                        badge.textContent = data.cartCount;
                        badge.classList.remove('d-none');
                    });

                    if (toast && toastBody) {
                        toastBody.innerHTML = `<i class="bi bi-check-circle-fill text-success"></i><span>${data.message}</span>`;
                        toast.show();
                    }
                } else if (toast && toastBody) {
                    toastBody.innerHTML = `<i class="bi bi-exclamation-triangle-fill text-warning"></i><span>${data.message || 'Gagal menambahkan produk.'}</span>`;
                    toast.show();
                }
            } catch (error) {
                if (toast && toastBody) {
                    toastBody.innerHTML = `<i class="bi bi-exclamation-triangle-fill text-danger"></i><span>Terjadi kesalahan jaringan.</span>`;
                    toast.show();
                }
            } finally {
                button.disabled = false;
                button.innerHTML = originalHtml;
            }
        });
    });
});
</script>
@endpush