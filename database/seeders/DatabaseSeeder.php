<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dliacrepes.com'],
            [
                'name' => 'Admin D\'lia Crepes',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $categoryNames = [
            'Sweet Crepes' => 'Crepes manis klasik dengan rasa ringan dan disukai semua usia.',
            'Chocolate Crepes' => 'Varian crepes cokelat yang rich, crunchy, dan bikin nagih.',
            'Cheese Crepes' => 'Crepes gurih manis dengan keju creamy dan topping premium.',
            'Fruit Crepes' => 'Crepes segar dengan buah pilihan dan saus manis lembut.',
            'Premium Crepes' => 'Menu signature dengan kombinasi topping spesial D\'lia Crepes.',
        ];

        foreach ($categoryNames as $name => $description) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'nama_kategori' => $name,
                    'deskripsi' => $description,
                    'status' => true,
                ]
            );
        }

        $categories = Category::pluck('id', 'nama_kategori');

        $products = [
            ['Chocolate Crepes', 'Choco Crunchy Crepes', 15000, 'Crepes renyah dengan cokelat crunchy favorit.', 'Perpaduan kulit crepes renyah, selai cokelat premium, dan topping crunchy yang cocok untuk camilan sore.', 'Kulit crepes, chocolate spread, choco crunch, susu kental manis.', true, true],
            ['Cheese Crepes', 'Cheese Milk Crepes', 16000, 'Crepes keju susu yang creamy dan gurih.', 'Menu klasik dengan keju melimpah, susu manis, dan tekstur kulit crepes yang renyah.', 'Kulit crepes, keju parut, susu kental manis, butter.', true, false],
            ['Fruit Crepes', 'Banana Chocolate Crepes', 17000, 'Pisang manis bertemu cokelat lembut.', 'Crepes buah dengan pisang matang pilihan, chocolate spread, dan topping manis yang seimbang.', 'Kulit crepes, pisang, chocolate spread, meses.', false, true],
            ['Fruit Crepes', 'Strawberry Cream Crepes', 18000, 'Crepes segar dengan strawberry dan cream lembut.', 'Rasa segar buah strawberry dipadukan cream lembut untuk pengalaman dessert yang ringan.', 'Kulit crepes, strawberry, whipped cream, saus strawberry.', false, true],
            ['Sweet Crepes', 'Oreo Vanilla Crepes', 16000, 'Vanilla creamy dengan taburan Oreo crunchy.', 'Menu favorit anak muda dengan rasa vanilla lembut dan remah Oreo yang crunchy.', 'Kulit crepes, vanilla cream, Oreo crumb, susu.', true, true],
            ['Premium Crepes', 'D\'lia Signature Premium', 22000, 'Menu signature dengan topping premium.', 'Kombinasi cokelat, keju, vanilla cream, dan crunchy topping khas D\'lia Crepes.', 'Kulit crepes, cokelat, keju, vanilla cream, choco crunch.', true, true],
            ['Chocolate Crepes', 'Double Choco Melt', 19000, 'Cokelat dobel untuk pecinta rasa manis pekat.', 'Cokelat lumer dengan tambahan choco chips dan kulit crepes super crispy.', 'Kulit crepes, double chocolate spread, choco chips.', false, true],
            ['Cheese Crepes', 'Cheese Choco Mix', 18000, 'Kombinasi keju gurih dan cokelat manis.', 'Rasa aman tapi tetap spesial: keju parut premium, chocolate spread, dan susu manis.', 'Kulit crepes, keju, chocolate spread, susu.', true, true],
        ];

        foreach ($products as [$categoryName, $name, $price, $short, $long, $composition, $bestSeller, $recommended]) {
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'kategori_id' => $categories[$categoryName],
                    'nama_produk' => $name,
                    'harga' => $price,
                    'deskripsi_singkat' => $short,
                    'deskripsi_lengkap' => $long,
                    'komposisi' => $composition,
                    'gambar' => null,
                    'status' => true,
                    'is_best_seller' => $bestSeller,
                    'is_recommended' => $recommended,
                ]
            );
        }

        WebsiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => "D'lia Crepes",
                'tagline' => 'Crepes Renyah, Manis, dan Bikin Nagih',
                'description' => 'D\'lia Crepes menghadirkan crepes renyah dengan varian rasa manis, creamy, dan segar. Cocok untuk camilan keluarga, teman nongkrong, maupun ide usaha kuliner kecil yang terlihat profesional.',
                'whatsapp_number' => '081234567890',
                'address' => 'Jakarta, Indonesia',
                'operational_hours' => 'Senin - Minggu, 10.00 - 21.00 WIB',
                'instagram_url' => 'https://instagram.com/dliacrepes',
                'tiktok_url' => 'https://www.tiktok.com/@dliacrepes',
                'facebook_url' => null,
                'google_maps_embed' => null,
                'footer_text' => 'D\'lia Crepes — crepes renyah untuk semua momen manis.',
            ]
        );

        $testimonials = [
            ['Alya Putri', 'Crepesnya renyah, toppingnya banyak, dan rasanya tidak bikin enek.', 5],
            ['Rizky Pratama', 'Menu cokelatnya mantap. Cocok buat camilan habis kerja.', 5],
            ['Nadia Salsabila', 'Adminnya ramah, tampilannya juga mudah dilihat untuk pilih menu.', 5],
        ];

        foreach ($testimonials as [$name, $content, $rating]) {
            Testimonial::updateOrCreate(
                ['nama_pelanggan' => $name],
                ['isi_testimoni' => $content, 'rating' => $rating, 'status' => true]
            );
        }
    }
}
