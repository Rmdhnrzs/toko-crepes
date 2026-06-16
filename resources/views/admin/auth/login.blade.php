<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — D'lia Crepes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>body{min-height:100vh;background:linear-gradient(135deg,#fff7e8,#ffe3af);font-family:Inter,system-ui}.login-card{background:#fffdf8;border:1px solid rgba(122,75,42,.1);border-radius:30px;box-shadow:0 25px 80px rgba(122,75,42,.16)}.btn-dlia{background:#e67b18;color:#fff;border:0;border-radius:999px;font-weight:800;padding:.85rem}.form-control{border-radius:16px;padding:.85rem 1rem}</style>
</head>
<body class="d-flex align-items-center py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="login-card p-4 p-md-5">
                <div class="text-center mb-4"><img src="{{ asset('images/logo-dlia.svg') }}" style="height:56px" alt="Logo"><h1 class="h4 fw-bold mt-3 mb-1">Login Admin</h1><p class="text-muted mb-0">Kelola produk dan konten website.</p></div>
                @if($errors->any())<div class="alert alert-danger rounded-4">{{ $errors->first() }}</div>@endif
                @if(session('success'))<div class="alert alert-success rounded-4">{{ session('success') }}</div>@endif
                <form method="POST" action="{{ route('admin.login.store') }}">
                    @csrf
                    <div class="mb-3"><label class="form-label fw-bold small">Email</label><input type="email" name="email" value="{{ old('email', 'admin@dliacrepes.com') }}" class="form-control" required autofocus></div>
                    <div class="mb-3"><label class="form-label fw-bold small">Password</label><input type="password" name="password" class="form-control" placeholder="password123" required></div>
                    <div class="d-flex justify-content-between align-items-center mb-4"><label class="small"><input type="checkbox" name="remember" class="form-check-input me-1"> Ingat saya</label><a href="{{ route('home') }}" class="small text-decoration-none">Kembali ke website</a></div>
                    <button class="btn btn-dlia w-100" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk Dashboard</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
