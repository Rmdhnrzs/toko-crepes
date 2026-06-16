<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'slug',
        'harga',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'komposisi',
        'gambar',
        'status',
        'is_best_seller',
        'is_recommended',
    ];

    protected $casts = [
        'harga' => 'integer',
        'status' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_recommended' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return Storage::url($this->gambar);
        }

        return asset('images/placeholder-crepes.svg');
    }

    public function getWhatsappMessageAttribute(): string
    {
        return "Halo, saya ingin memesan produk D'lia Crepes: {$this->nama_produk}";
    }
}
