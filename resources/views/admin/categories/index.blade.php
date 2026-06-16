@extends('admin.layouts.app')
@section('title', 'Kelola Kategori')
@section('heading', 'Kelola Kategori')
@section('content')
<div class="content-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Data Kategori</h5><a href="{{ route('admin.categories.create') }}" class="btn btn-dlia"><i class="bi bi-plus-circle me-1"></i>Tambah Kategori</a></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th>Jumlah Produk</th><th>Status</th><th class="text-end">Menu</th></tr></thead>
            <tbody>
            @forelse($categories as $category)
                <tr><td class="fw-bold">{{ $category->nama_kategori }}</td><td>{{ $category->slug }}</td><td class="text-muted small">{{ $category->deskripsi }}</td><td>{{ $category->products_count }}</td><td><span class="badge {{ $category->status ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $category->status ? 'Aktif' : 'Nonaktif' }}</span></td><td class="text-end"><div class="d-inline-flex gap-1"><a href="{{ route('admin.categories.edit',$category) }}" class="btn btn-sm btn-outline-primary rounded-pill">Edit</a><form action="{{ route('admin.categories.destroy',$category) }}" method="POST" data-confirm-delete>@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button></form></div></td></tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Kategori belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $categories->links() }}
</div>
@endsection
