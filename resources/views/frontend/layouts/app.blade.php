<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $globalSetting?->brand_name ?? "D'lia Crepes")</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root{--cream:#fff7e8;--soft:#ffe7bb;--orange:#f59f3a;--orange-dark:#d97706;--brown:#734421;--muted:#7b6b5b;--white:#fffdf8}
        body{font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:var(--cream);color:#2f241b}
        .navbar-blur{background:rgba(255,253,248,.9);backdrop-filter:blur(14px);border-bottom:1px solid rgba(122,75,42,.08)}
        .brand-logo{height:42px}.text-brown{color:var(--brown)}.text-orange{color:var(--orange-dark)}
        .btn-dlia{background:linear-gradient(135deg,#f59f3a,#e67b18);color:#fff;border:0;border-radius:999px;padding:.8rem 1.2rem;font-weight:700;box-shadow:0 14px 30px rgba(217,119,6,.22)}
        .btn-dlia:hover{color:#fff;transform:translateY(-1px);filter:brightness(.98)}
        .btn-soft{background:#fff;border:1px solid rgba(122,75,42,.12);border-radius:999px;color:var(--brown);font-weight:700;padding:.8rem 1.2rem}
        .section-title{font-weight:850;letter-spacing:-.04em;color:var(--brown)}
        .hero-card,.soft-card{background:rgba(255,253,248,.78);border:1px solid rgba(122,75,42,.1);border-radius:30px;box-shadow:0 22px 60px rgba(122,75,42,.08)}
        .product-card{background:#fffdf8;border:1px solid rgba(122,75,42,.09);border-radius:26px;box-shadow:0 18px 45px rgba(122,75,42,.08);transition:.25s ease;overflow:hidden;height:100%}
        .product-card:hover{transform:translateY(-5px);box-shadow:0 24px 65px rgba(122,75,42,.14)}
        .product-img{height:220px;width:100%;object-fit:cover;background:#fff2d4}.badge-soft{background:#fff0d2;color:#935512;border:1px solid #ffdca4}.price{color:#d97706;font-weight:850}
        .footer{background:#402512;color:#fff7e8}.footer a{color:#ffe6ba;text-decoration:none}.footer a:hover{color:white}
        .form-control,.form-select{border-radius:16px;border-color:#efd8ba;padding:.8rem 1rem}.form-control:focus,.form-select:focus{border-color:#f59f3a;box-shadow:0 0 0 .2rem rgba(245,159,58,.15)}
        .nav-link{font-weight:700;color:#614025}.nav-link:hover,.nav-link.active{color:#d97706}
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top navbar-blur">
    <div class="container py-2">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ $globalSetting?->logo_url ?? asset('images/logo-dlia.svg') }}" class="brand-logo" alt="Logo D'lia Crepes">
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-dlia btn-sm" href="{{ ($globalSetting?->whatsapp_link ?? 'https://wa.me/6281234567890') }}" target="_blank"><i class="bi bi-whatsapp me-1"></i> Pesan</a></li>
                <li class="nav-item"><a class="btn btn-soft btn-sm" href="{{ route('admin.login') }}">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <img src="{{ $globalSetting?->logo_url ?? asset('images/logo-dlia.svg') }}" style="height:48px" alt="Logo">
                <p class="mt-3 mb-0 text-white-50">{{ $globalSetting?->description ?? 'Crepes renyah dengan banyak varian rasa.' }}</p>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold">Navigasi</h6>
                <div class="d-grid gap-2 small">
                    <a href="{{ route('menu.index') }}">Menu Produk</a>
                    <a href="{{ route('about') }}">Tentang Kami</a>
                    <a href="{{ route('contact') }}">Kontak</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h6 class="fw-bold">Kontak</h6>
                <p class="small text-white-50 mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $globalSetting?->address ?? 'Jakarta, Indonesia' }}</p>
                <p class="small text-white-50 mb-2"><i class="bi bi-clock me-1"></i>{{ $globalSetting?->operational_hours ?? '10.00 - 21.00 WIB' }}</p>
                <a href="{{ $globalSetting?->whatsapp_link ?? '#' }}" target="_blank" class="small"><i class="bi bi-whatsapp me-1"></i>{{ $globalSetting?->whatsapp_number ?? '081234567890' }}</a>
            </div>
        </div>
        <hr class="border-light opacity-10 my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small text-white-50">
            <span>{{ $globalSetting?->footer_text ?? "© ".date('Y')." D'lia Crepes. Semua hak dilindungi." }}</span>
            <span>Website katalog produk UMKM profesional.</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({duration:700,once:true,offset:80});</script>
@if(session('success'))<script>Swal.fire({icon:'success',title:'Berhasil',text:@json(session('success')),timer:2200,showConfirmButton:false});</script>@endif
@if(session('error'))<script>Swal.fire({icon:'error',title:'Oops',text:@json(session('error'))});</script>@endif
@stack('scripts')
</body>
</html>
