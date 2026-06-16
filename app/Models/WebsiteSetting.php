<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_name',
        'tagline',
        'description',
        'whatsapp_number',
        'address',
        'operational_hours',
        'instagram_url',
        'tiktok_url',
        'facebook_url',
        'google_maps_embed',
        'logo',
        'banner_image',
        'footer_text',
    ];

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return Storage::url($this->logo);
        }

        return asset('images/logo-dlia.svg');
    }

    public function getBannerUrlAttribute(): string
    {
        if ($this->banner_image && Storage::disk('public')->exists($this->banner_image)) {
            return Storage::url($this->banner_image);
        }

        return asset('images/hero-crepes.svg');
    }

    public function getWhatsappLinkAttribute(): string
    {
        $number = preg_replace('/[^0-9]/', '', (string) $this->whatsapp_number);
        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return 'https://wa.me/'.$number;
    }
}
