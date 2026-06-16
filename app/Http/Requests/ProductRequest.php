<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'kategori_id' => ['required', 'exists:categories,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('products', 'slug')->ignore($productId)],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi_singkat' => ['required', 'string', 'max:220'],
            'deskripsi_lengkap' => ['required', 'string'],
            'komposisi' => ['nullable', 'string'],
            'gambar' => [$this->isMethod('post') ? 'nullable' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_recommended' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Kategori produk wajib dipilih.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'deskripsi_singkat.required' => 'Deskripsi singkat wajib diisi.',
            'deskripsi_lengkap.required' => 'Deskripsi lengkap wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar hanya jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
