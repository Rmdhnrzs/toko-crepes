@extends('admin.layouts.app')
@section('title', 'Kelola Produk')
@section('heading', 'Kelola Produk')
@section('content')
<div class="content-card p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">
        <form method="GET" class="row g-2 flex-grow-1">
            <div class="col-md-5"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari produk..."></div>
            <div class="col-md-4"><select name="category_id" class="form-select"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->nama_kategori }}</option>@endforeach</select></div>
            <div class="col-md-3 d-grid"><button class="btn btn-outline-secondary rounded-pill">Filter</button></div>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-dlia"><i class="bi bi-plus-circle me-1"></i>Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Gambar</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Badge</th><th>Status</th><th class="text-end">Menu</th></tr></thead>
            <tbody>
            @forelse($products as $product)
                <tr>
                    <td><img src="{{ $product->image_url }}" class="img-preview" alt="{{ $product->nama_produk }}"></td>
                    <td><strong>{{ $product->nama_produk }}</strong><br><span class="text-muted small">{{ $product->deskripsi_singkat }}</span></td>
                    <td>{{ $product->category?->nama_kategori }}</td>
                    <td>Rp {{ number_format($product->harga,0,',','.') }}</td>
                    <td>@if($product->is_best_seller)<span class="badge text-bg-warning">Best</span>@endif @if($product->is_recommended)<span class="badge text-bg-info">Rekom</span>@endif</td>
                    <td><span class="badge {{ $product->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->status ? 'Tersedia' : 'Off' }}</span></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-sm btn-outline-primary rounded-pill">Edit</a>
                            <form action="{{ route('admin.products.destroy',$product) }}" method="POST" data-confirm-delete>@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Produk belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection
