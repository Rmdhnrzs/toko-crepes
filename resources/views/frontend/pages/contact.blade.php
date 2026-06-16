@extends('frontend.layouts.app')
@section('title', 'Kontak — '.($globalSetting?->brand_name ?? "D'lia Crepes"))
@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="text-orange fw-bold">Kontak Kami</span>
            <h1 class="section-title">Mau pesan atau tanya menu?</h1>
            <p class="text-muted">Hubungi kami melalui WhatsApp atau media sosial yang tersedia.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="soft-card p-4 h-100">
                    <h4 class="fw-bold text-brown mb-3">Informasi Kontak</h4>
                    <div class="d-grid gap-3">
                        <div><strong><i class="bi bi-whatsapp text-orange me-2"></i>WhatsApp</strong><br><a href="{{ $globalSetting?->whatsapp_link ?? '#' }}" target="_blank">{{ $globalSetting?->whatsapp_number ?? '081234567890' }}</a></div>
                        <div><strong><i class="bi bi-geo-alt text-orange me-2"></i>Alamat</strong><br><span class="text-muted">{{ $globalSetting?->address ?? 'Jakarta, Indonesia' }}</span></div>
                        <div><strong><i class="bi bi-clock text-orange me-2"></i>Jam Operasional</strong><br><span class="text-muted">{{ $globalSetting?->operational_hours ?? '10.00 - 21.00 WIB' }}</span></div>
                        @if($globalSetting?->instagram_url)<div><strong><i class="bi bi-instagram text-orange me-2"></i>Instagram</strong><br><a href="{{ $globalSetting->instagram_url }}" target="_blank">{{ $globalSetting->instagram_url }}</a></div>@endif
                        @if($globalSetting?->tiktok_url)<div><strong><i class="bi bi-tiktok text-orange me-2"></i>TikTok</strong><br><a href="{{ $globalSetting->tiktok_url }}" target="_blank">{{ $globalSetting->tiktok_url }}</a></div>@endif
                    </div>
                    <a href="{{ $globalSetting?->whatsapp_link ?? '#' }}" target="_blank" class="btn btn-dlia mt-4 w-100"><i class="bi bi-whatsapp me-1"></i> Pesan Sekarang</a>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="soft-card p-4">
                    <h4 class="fw-bold text-brown mb-3">Kirim Pesan</h4>
                    <form onsubmit="event.preventDefault(); Swal.fire({icon:'success',title:'Pesan siap dikirim',text:'Silakan lanjutkan melalui WhatsApp agar lebih cepat diproses.'});">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-bold small">Nama</label><input class="form-control" placeholder="Nama kamu" required></div>
                            <div class="col-md-6"><label class="form-label fw-bold small">No. WhatsApp</label><input class="form-control" placeholder="08xxxxxxxxxx" required></div>
                            <div class="col-12"><label class="form-label fw-bold small">Pesan</label><textarea class="form-control" rows="5" placeholder="Tulis pertanyaan atau pesanan kamu" required></textarea></div>
                            <div class="col-12 d-grid"><button class="btn btn-dlia" type="submit">Kirim Pesan</button></div>
                        </div>
                    </form>
                    @if($globalSetting?->google_maps_embed)
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden mt-4">{!! $globalSetting->google_maps_embed !!}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
