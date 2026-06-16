@extends('frontend.layouts.app')
@section('title', ($globalSetting?->brand_name ?? "D'lia Crepes").' — Crepes Renyah dan Manis')
@section('content')
<section class="py-5">
    <div class="container py-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge badge-soft rounded-pill mb-3 px-3 py-2"><i class="bi bi-stars me-1"></i> Fresh, crispy, and made with love</span>
                <h1 class="display-4 section-title mb-3">{{ $globalSetting?->brand_name ?? "D'lia Crepes" }}</h1>
                <p class="lead text-muted mb-3">{{ $globalSetting?->tagline ?? 'Crepes Renyah, Manis, dan Bikin Nagih' }}</p>
                <p class="text-muted mb-4">{{ $globalSetting?->description ?? 'Nikmati crepes favoritmu dengan rasa yang berbeda, tampilan menarik, dan kualitas bahan yang terjaga.' }}</p>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="{{ route('menu.index') }}" class="btn btn-dlia"><i class="bi bi-grid me-1"></i> Lihat Menu</a>
                    <a href="{{ route('contact') }}" class="btn btn-soft"><i class="bi bi-chat-dots me-1"></i> Hubungi Kami</a>
                    <a href="{{ $globalSetting?->whatsapp_link ?? '#' }}" target="_blank" class="btn btn-soft"><i class="bi bi-whatsapp me-1"></i> Pesan Sekarang</a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-card p-3 p-md-4">
                    <img src="{{ $globalSetting?->banner_url ?? asset('images/hero-crepes.svg') }}" class="img-fluid rounded-5" alt="Hero D'lia Crepes">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row g-3">
            @foreach([
                ['bi-patch-check','Bahan Berkualitas','Dibuat dari bahan pilihan agar rasa tetap konsisten.'],
                ['bi-cash-coin','Harga Bersahabat','Cocok untuk pelajar, keluarga, dan semua usia.'],
                ['bi-cup-straw','Banyak Varian','Pilihan topping manis, creamy, buah, dan premium.'],
                ['bi-emoji-smile','Pelayanan Ramah','Mudah pesan dan nyaman untuk pelanggan baru.'],
            ] as [$icon,$title,$text])
            <div class="col-md-6 col-lg-3" data-aos="fade-up">
                <div class="soft-card p-4 h-100">
                    <div class="fs-2 text-orange"><i class="bi {{ $icon }}"></i></div>
                    <h5 class="fw-bold text-brown mt-2">{{ $title }}</h5>
                    <p class="text-muted small mb-0">{{ $text }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="text-orange fw-bold">Menu Favorit</span>
                <h2 class="section-title mb-0">Produk Populer</h2>
            </div>
            <a href="{{ route('menu.index') }}" class="btn btn-soft d-none d-md-inline-flex">Lihat Semua</a>
        </div>
        <div class="row g-4">
            @forelse($popularProducts as $product)
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                @include('frontend.components.product-card', ['product' => $product])
            </div>
            @empty
            <div class="col-12"><div class="soft-card p-5 text-center text-muted">Produk populer belum tersedia.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-orange fw-bold">Kategori</span>
            <h2 class="section-title">Pilih Rasa Favoritmu</h2>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach($categories as $category)
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in">
                <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                    <div class="soft-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="fw-bold text-brown mb-1">{{ $category->nama_kategori }}</h5>
                                <p class="text-muted small mb-0">{{ $category->deskripsi }}</p>
                            </div>
                            <span class="badge badge-soft rounded-pill">{{ $category->active_products_count }} menu</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="text-orange fw-bold">Testimoni</span>
            <h2 class="section-title">Kata Pelanggan</h2>
        </div>
        <div class="row g-4">
            @foreach($testimonials as $testimonial)
            <div class="col-md-4" data-aos="fade-up">
                <div class="soft-card p-4 h-100">
                    <div class="text-warning mb-2">@for($i=0;$i<$testimonial->rating;$i++)<i class="bi bi-star-fill"></i>@endfor</div>
                    <p class="text-muted">“{{ $testimonial->isi_testimoni }}”</p>
                    <h6 class="fw-bold text-brown mb-0">{{ $testimonial->nama_pelanggan }}</h6>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
