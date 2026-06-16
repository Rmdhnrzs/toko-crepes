<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin D\'lia Crepes')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:#fff7e8;color:#2f241b}
        .admin-shell{min-height:100vh}.sidebar{background:#402512;color:#fff7e8;min-height:100vh;position:sticky;top:0}.sidebar a{color:#ffe6ba;text-decoration:none;border-radius:14px;padding:.75rem .9rem;font-weight:700}.sidebar a:hover,.sidebar a.active{background:#f59f3a;color:white}.content-card{background:#fffdf8;border:1px solid rgba(122,75,42,.1);border-radius:22px;box-shadow:0 18px 45px rgba(122,75,42,.08)}.btn-dlia{background:#e67b18;color:#fff;border:0;border-radius:999px;font-weight:700}.btn-dlia:hover{background:#d97706;color:#fff}.form-control,.form-select{border-radius:14px;border-color:#efd8ba;padding:.75rem 1rem}.table> :not(caption)>*>*{vertical-align:middle}.badge-soft{background:#fff0d2;color:#935512;border:1px solid #ffdca4}.img-preview{width:90px;height:70px;object-fit:cover;border-radius:14px;background:#fff2d4}
        @media(max-width:991px){.sidebar{min-height:auto;position:relative}.admin-shell{display:block!important}}
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-shell d-lg-flex">
    <aside class="sidebar p-3 p-lg-4 col-lg-3 col-xl-2">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ route('admin.dashboard') }}" class="p-0 bg-transparent"><img src="{{ asset('images/logo-dlia.svg') }}" style="height:44px" alt="Logo"></a>
            <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu"><i class="bi bi-list"></i></button>
        </div>
        <div id="adminMenu" class="collapse d-lg-block">
            <nav class="d-grid gap-2">
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam me-2"></i>Produk</a>
                <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags me-2"></i>Kategori</a>
                <a class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear me-2"></i>Setting Website</a>
                <a href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a>
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">@csrf<button class="btn btn-outline-light w-100 rounded-pill" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Logout</button></form>
            </nav>
        </div>
    </aside>
    <main class="flex-grow-1 p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">@yield('heading', 'Admin Panel')</h1>
                <p class="text-muted mb-0 small">Kelola katalog dan konten D'lia Crepes secara dinamis.</p>
            </div>
            <div class="d-none d-md-block text-end small text-muted">Login sebagai<br><strong>{{ auth()->user()->name ?? 'Admin' }}</strong></div>
        </div>
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))<script>Swal.fire({icon:'success',title:'Berhasil',text:@json(session('success')),timer:2200,showConfirmButton:false});</script>@endif
@if(session('error'))<script>Swal.fire({icon:'error',title:'Oops',text:@json(session('error'))});</script>@endif
<script>
document.querySelectorAll('[data-confirm-delete]').forEach(form=>{form.addEventListener('submit',function(e){e.preventDefault();Swal.fire({title:'Hapus data?',text:'Data yang dihapus tidak bisa dikembalikan.',icon:'warning',showCancelButton:true,confirmButtonText:'Ya, hapus',cancelButtonText:'Batal',confirmButtonColor:'#dc3545',cancelButtonColor:'#6c757d'}).then(r=>{if(r.isConfirmed) form.submit();});});});
function previewImage(input, targetId){const target=document.getElementById(targetId);if(input.files&&input.files[0]&&target){target.src=URL.createObjectURL(input.files[0]);}}
</script>
@stack('scripts')
</body>
</html>
