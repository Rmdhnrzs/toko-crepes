@if($errors->any())<div class="alert alert-danger rounded-4"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="row g-3">
    <div class="col-md-6"><label class="form-label fw-bold">Nama Kategori</label><input name="nama_kategori" value="{{ old('nama_kategori',$category->nama_kategori) }}" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label fw-bold">Slug <span class="text-muted small">opsional</span></label><input name="slug" value="{{ old('slug',$category->slug) }}" class="form-control" placeholder="otomatis jika kosong"></div>
    <div class="col-12"><label class="form-label fw-bold">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi',$category->deskripsi) }}</textarea></div>
    <div class="col-12"><div class="form-check form-switch"><input type="hidden" name="status" value="0"><input class="form-check-input" type="checkbox" name="status" value="1" @checked(old('status',$category->status ?? true))><label class="form-check-label fw-bold">Kategori aktif</label></div></div>
</div>
<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill">Batal</a><button class="btn btn-dlia px-4">Simpan Kategori</button></div>
