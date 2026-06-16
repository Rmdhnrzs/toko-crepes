@extends('frontend.layouts.app')
@section('title', 'Tentang Kami — '.($globalSetting?->brand_name ?? "D'lia Crepes"))
@section('content')
<section class="py-5">
    <div class="container py-lg-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="text-orange fw-bold">Tentang D'lia Crepes</span>
                <h1 class="section-title mb-3">Crepes hangat untuk momen manis setiap hari.</h1>
                <p class="text-muted fs-5">{{ $globalSetting?->description ?? 'D\'lia Crepes hadir sebagai brand makanan ringan yang mengutamakan rasa, tekstur, dan pengalaman pelanggan.' }}</p>
                <p class="text-muted">Kami percaya makanan sederhana bisa terasa spesial jika dibuat dengan bahan yang baik, pilihan rasa yang jelas, dan pelayanan yang ramah.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="hero-card p-4">
                    <img src="{{ asset('images/hero-crepes.svg') }}" class="img-fluid rounded-5" alt="Tentang D'lia Crepes">
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="soft-card p-4 h-100">
                    <h3 class="fw-bold text-brown">Visi</h3>
                    <p class="text-muted mb-0">Menjadi brand crepes lokal yang dikenal karena rasa yang konsisten, tampilan menarik, dan pengalaman pelanggan yang menyenangkan.</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up">
                <div class="soft-card p-4 h-100">
                    <h3 class="fw-bold text-brown">Misi</h3>
                    <p class="text-muted mb-0">Menyediakan crepes berkualitas dengan harga bersahabat, pilihan rasa variatif, dan sistem pemesanan yang mudah.</p>
                </div>
            </div>
        </div>
        <div class="row g-3 mt-3">
            @foreach(['Rasa enak','Harga bersahabat','Bahan berkualitas','Pelayanan ramah'] as $value)
            <div class="col-md-3" data-aos="zoom-in"><div class="soft-card p-4 text-center fw-bold text-brown h-100"><i class="bi bi-check-circle-fill text-orange me-1"></i>{{ $value }}</div></div>
            @endforeach
        </div>
    </div>
</section>
@endsection
