@if($errors->any())<div class="alert alert-danger rounded-4"><strong>Periksa form:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="row g-4">
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label fw-bold">Nama Produk</label><input type="text" name="nama_produk" value="{{ old('nama_produk',$product->nama_produk) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label fw-bold">Kategori</label><select name="kategori_id" class="form-select" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('kategori_id',$product->kategori_id)==$category->id)>{{ $category->nama_kategori }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label fw-bold">Slug <span class="text-muted small">opsional</span></label><input type="text" name="slug" value="{{ old('slug',$product->slug) }}" class="form-control" placeholder="otomatis jika kosong"></div>
            <div class="col-md-6"><label class="form-label fw-bold">Harga</label><input type="number" name="harga" value="{{ old('harga',$product->harga) }}" class="form-control" min="0" required></div>
            <div class="col-12"><label class="form-label fw-bold">Deskripsi Singkat</label><input type="text" name="deskripsi_singkat" value="{{ old('deskripsi_singkat',$product->deskripsi_singkat) }}" class="form-control" maxlength="220" required></div>
            <div class="col-12"><label class="form-label fw-bold">Deskripsi Lengkap</label><textarea name="deskripsi_lengkap" rows="5" class="form-control" required>{{ old('deskripsi_lengkap',$product->deskripsi_lengkap) }}</textarea></div>
            <div class="col-12"><label class="form-label fw-bold">Komposisi / Topping</label><textarea name="komposisi" rows="3" class="form-control">{{ old('komposisi',$product->komposisi) }}</textarea></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="border rounded-4 p-3 bg-white">
            <label class="form-label fw-bold">Gambar Produk</label>
            <img id="gambarPreview" src="{{ $product->image_url }}" class="w-100 rounded-4 mb-3" style="height:220px;object-fit:cover" alt="Preview">
            <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(this,'gambarPreview')">
            <small class="text-muted">Format jpg, jpeg, png, webp. Maksimal 2 MB.</small>
        </div>
        <div class="border rounded-4 p-3 bg-white mt-3">
            <div class="form-check form-switch mb-2"><input type="hidden" name="status" value="0"><input class="form-check-input" type="checkbox" name="status" value="1" @checked(old('status',$product->status ?? true))><label class="form-check-label fw-bold">Produk tersedia</label></div>
            <div class="form-check form-switch mb-2"><input type="hidden" name="is_best_seller" value="0"><input class="form-check-input" type="checkbox" name="is_best_seller" value="1" @checked(old('is_best_seller',$product->is_best_seller))><label class="form-check-label fw-bold">Best seller</label></div>
            <div class="form-check form-switch"><input type="hidden" name="is_recommended" value="0"><input class="form-check-input" type="checkbox" name="is_recommended" value="1" @checked(old('is_recommended',$product->is_recommended))><label class="form-check-label fw-bold">Recommended</label></div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill">Batal</a><button class="btn btn-dlia px-4">Simpan Produk</button></div>
