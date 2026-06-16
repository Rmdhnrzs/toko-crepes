@extends('admin.layouts.app')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Total Produk',$stats['total_products'],'bi-box-seam'],
        ['Total Kategori',$stats['total_categories'],'bi-tags'],
        ['Produk Tersedia',$stats['available_products'],'bi-check-circle'],
        ['Tidak Tersedia',$stats['unavailable_products'],'bi-x-circle'],
        ['Best Seller',$stats['best_seller_products'],'bi-star'],
    ] as [$label,$value,$icon])
    <div class="col-sm-6 col-xl">
        <div class="content-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div><p class="text-muted small mb-1">{{ $label }}</p><h3 class="fw-bold mb-0">{{ $value }}</h3></div>
                <span class="badge badge-soft rounded-pill fs-5"><i class="bi {{ $icon }}"></i></span>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="content-card p-4 h-100">
            <h5 class="fw-bold mb-3">Shortcut</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-dlia"><i class="bi bi-plus-circle me-1"></i>Tambah Produk</a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill">Kelola Produk</a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill">Kelola Kategori</a>
                <a href="{{ route('admin.settings.edit') }}" class="btn btn-outline-secondary rounded-pill">Konten Website</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="content-card p-4">
            <h5 class="fw-bold mb-3">Produk Terbaru</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($latestProducts as $product)
                        <tr><td class="fw-bold">{{ $product->nama_produk }}</td><td>{{ $product->category?->nama_kategori }}</td><td>Rp {{ number_format($product->harga,0,',','.') }}</td><td><span class="badge {{ $product->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status ? 'Tersedia' : 'Tidak tersedia' }}</span></td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
