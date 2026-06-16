@extends('frontend.layouts.app')
@section('title', 'Menu Produk — '.($globalSetting?->brand_name ?? "D'lia Crepes"))
@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="text-orange fw-bold">Menu D'lia Crepes</span>
            <h1 class="section-title">Pilih Crepes Favoritmu</h1>
            <p class="text-muted">Gunakan pencarian, filter kategori, dan sorting agar lebih cepat menemukan menu yang cocok.</p>
        </div>

        <form method="GET" action="{{ route('menu.index') }}" class="soft-card p-3 p-md-4 mb-4" data-aos="fade-up">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Cari Produk</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Contoh: cokelat, cheese, oreo">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kategori</label>
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="latest" @selected(request('sort') === 'latest')>Produk terbaru</option>
                        <option value="price_low" @selected(request('sort') === 'price_low')>Harga terendah</option>
                        <option value="price_high" @selected(request('sort') === 'price_high')>Harga tertinggi</option>
                        <option value="popular" @selected(request('sort') === 'popular')>Produk populer</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-dlia" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
                </div>
            </div>
        </form>

        <div class="row g-4">
            @forelse($products as $product)
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                @include('frontend.components.product-card', ['product' => $product])
            </div>
            @empty
            <div class="col-12">
                <div class="soft-card p-5 text-center">
                    <div class="fs-1 text-orange"><i class="bi bi-search-heart"></i></div>
                    <h4 class="fw-bold text-brown mt-2">Produk tidak ditemukan</h4>
                    <p class="text-muted mb-3">Coba gunakan kata kunci lain atau reset filter.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-soft">Reset Filter</a>
                </div>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</section>
@endsection
