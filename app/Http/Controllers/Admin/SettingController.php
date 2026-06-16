<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = WebsiteSetting::firstOrCreate([], [
            'brand_name' => "D'lia Crepes",
            'tagline' => 'Crepes Renyah, Manis, dan Bikin Nagih',
            'description' => 'Website katalog produk D\'lia Crepes.',
            'whatsapp_number' => '081234567890',
            'address' => 'Jakarta, Indonesia',
            'operational_hours' => 'Senin - Minggu, 10.00 - 21.00 WIB',
            'footer_text' => "© ".date('Y')." D'lia Crepes. Semua hak dilindungi.",
        ]);

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(SettingRequest $request)
    {
        $setting = WebsiteSetting::firstOrCreate([]);
        $data = $request->validated();

        foreach (['logo', 'banner_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($setting->{$field}) {
                    Storage::disk('public')->delete($setting->{$field});
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            }
        }

        $setting->update($data);

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}
