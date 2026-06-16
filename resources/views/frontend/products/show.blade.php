@extends('frontend.layouts.app')
@section('title', $product->nama_produk.' — '.($globalSetting?->brand_name ?? "D'lia Crepes"))
@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-card p-3">
                    <img src="{{ $product->image_url }}" class="img-fluid rounded-5 w-100" alt="{{ $product->nama_produk }}">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="badge badge-soft rounded-pill mb-2">{{ $product->category?->nama_kategori }}</span>
                @if($product->is_best_seller)<span class="badge text-bg-warning rounded-pill mb-2">Best Seller</span>@endif
                @if($product->is_recommended)<span class="badge text-bg-success rounded-pill mb-2">Recommended</span>@endif
                <h1 class="section-title mb-2">{{ $product->nama_produk }}</h1>
                <div class="display-6 price mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                <p class="text-muted fs-5">{{ $product->deskripsi_singkat }}</p>
                <div class="soft-card p-4 mb-4">
                    <h6 class="fw-bold text-brown">Deskripsi Produk</h6>
                    <p class="text-muted mb-3">{{ $product->deskripsi_lengkap }}</p>
                    @if($product->komposisi)
                    <h6 class="fw-bold text-brown">Komposisi / Topping</h6>
                    <p class="text-muted mb-0">{{ $product->komposisi }}</p>
                    @endif
                </div>
                @php
                    $waNumber = preg_replace('/[^0-9]/', '', $globalSetting?->whatsapp_number ?? '081234567890');
                    if(str_starts_with($waNumber, '0')) $waNumber = '62'.substr($waNumber, 1);
                    $waUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode($product->whatsapp_message);
                @endphp
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="{{ $waUrl }}" target="_blank" class="btn btn-dlia"><i class="bi bi-whatsapp me-1"></i> Pesan via WhatsApp</a>
                    <a href="{{ route('menu.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Kembali ke Menu</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($recommendedProducts->isNotEmpty())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-orange fw-bold">Rekomendasi</span>
                <h2 class="section-title mb-0">Menu Lainnya</h2>
            </div>
        </div>
        <div class="row g-4">
            @foreach($recommendedProducts as $product)
            <div class="col-md-6 col-lg-3" data-aos="fade-up">
                @include('frontend.components.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
