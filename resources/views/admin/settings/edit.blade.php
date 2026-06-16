@extends('admin.layouts.app')
@section('title', 'Setting Website')
@section('heading', 'Setting Website')
@section('content')
<div class="content-card p-4">
@if($errors->any())<div class="alert alert-danger rounded-4"><strong>Periksa form:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label fw-bold">Nama Brand</label><input name="brand_name" value="{{ old('brand_name',$setting->brand_name) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-bold">Tagline</label><input name="tagline" value="{{ old('tagline',$setting->tagline) }}" class="form-control" required></div>
            <div class="col-12"><label class="form-label fw-bold">Deskripsi Brand</label><textarea name="description" rows="5" class="form-control" required>{{ old('description',$setting->description) }}</textarea></div>
            <div class="col-md-6"><label class="form-label fw-bold">Nomor WhatsApp</label><input name="whatsapp_number" value="{{ old('whatsapp_number',$setting->whatsapp_number) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-bold">Jam Operasional</label><input name="operational_hours" value="{{ old('operational_hours',$setting->operational_hours) }}" class="form-control" required></div>
            <div class="col-12"><label class="form-label fw-bold">Alamat</label><textarea name="address" rows="3" class="form-control" required>{{ old('address',$setting->address) }}</textarea></div>
            <div class="col-md-4"><label class="form-label fw-bold">Instagram URL</label><input name="instagram_url" value="{{ old('instagram_url',$setting->instagram_url) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label fw-bold">TikTok URL</label><input name="tiktok_url" value="{{ old('tiktok_url',$setting->tiktok_url) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Facebook URL</label><input name="facebook_url" value="{{ old('facebook_url',$setting->facebook_url) }}" class="form-control"></div>
            <div class="col-12"><label class="form-label fw-bold">Google Maps Embed</label><textarea name="google_maps_embed" rows="4" class="form-control" placeholder="Tempel iframe Google Maps jika ada">{{ old('google_maps_embed',$setting->google_maps_embed) }}</textarea></div>
            <div class="col-12"><label class="form-label fw-bold">Teks Footer</label><input name="footer_text" value="{{ old('footer_text',$setting->footer_text) }}" class="form-control"></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="border rounded-4 p-3 bg-white mb-3">
            <label class="form-label fw-bold">Logo</label>
            <img id="logoPreview" src="{{ $setting->logo_url }}" class="w-100 rounded-4 mb-3" style="height:120px;object-fit:contain;background:#fff7e8" alt="Logo">
            <input type="file" name="logo" class="form-control" accept="image/*" onchange="previewImage(this,'logoPreview')">
        </div>
        <div class="border rounded-4 p-3 bg-white">
            <label class="form-label fw-bold">Banner Homepage</label>
            <img id="bannerPreview" src="{{ $setting->banner_url }}" class="w-100 rounded-4 mb-3" style="height:190px;object-fit:cover;background:#fff7e8" alt="Banner">
            <input type="file" name="banner_image" class="form-control" accept="image/*" onchange="previewImage(this,'bannerPreview')">
        </div>
    </div>
</div>
<div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill">Batal</a><button class="btn btn-dlia px-4">Simpan Pengaturan</button></div>
</form>
</div>
@endsection
