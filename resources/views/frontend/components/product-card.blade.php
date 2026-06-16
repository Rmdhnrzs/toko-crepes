<div class="product-card">
    <img src="{{ $product->image_url }}" class="product-img" alt="{{ $product->nama_produk }}">
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="badge badge-soft rounded-pill">{{ $product->category?->nama_kategori }}</span>
            @if($product->is_best_seller)<span class="badge text-bg-warning rounded-pill">Best Seller</span>@endif
        </div>
        <h5 class="fw-bold text-brown mb-1">{{ $product->nama_produk }}</h5>
        <p class="text-muted small mb-3">{{ $product->deskripsi_singkat }}</p>
        <div class="d-flex align-items-center justify-content-between gap-2">
            <span class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
            <a href="{{ route('menu.show', $product->slug) }}" class="btn btn-sm btn-dlia">Detail</a>
        </div>
    </div>
</div>
