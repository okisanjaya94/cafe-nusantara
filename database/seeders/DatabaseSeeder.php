<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\CafeProfile;
use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Cafe',
            'email' => 'admin@cafe.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Kasir Cafe',
            'email' => 'kasir@cafe.com',
            'password' => bcrypt('password'),
            'role' => 'cashier',
        ]);

        CafeProfile::create([
            'cafe_name' => 'Kopi Nusantara',
            'description' => 'Nikmati pengalaman ngopi terbaik dengan biji kopi pilihan dari seluruh Nusantara. Suasana nyaman, cocok untuk bekerja dan bersantai.',
            'address' => 'Jl. Kopi Nikmat No. 123, Jakarta Selatan',
            'phone' => '021-12345678',
            'whatsapp_number' => '6281234567890',
            'email' => 'hello@kopinusantara.com',
            'opening_hours' => 'Sen - Minggu: 08:00 - 22:00',
            'lat' => -6.2088,
            'lng' => 106.8456,
        ]);

        $kopi = Category::create(['name' => 'Kopi', 'description' => 'Minuman kopi spesial']);
        $nonKopi = Category::create(['name' => 'Non-Kopi', 'description' => 'Minuman non-kopi']);
        $makanan = Category::create(['name' => 'Makanan', 'description' => 'Makanan ringan & berat']);
        $dessert = Category::create(['name' => 'Dessert', 'description' => 'Camilan manis']);

        $menuItems = [
            ['category_id' => $kopi->id, 'name' => 'Espresso', 'description' => 'Espresso murni dengan crema sempurna', 'price' => 25000, 'is_featured' => true],
            ['category_id' => $kopi->id, 'name' => 'Cappuccino', 'description' => 'Espresso dengan steamed milk dan foam tebal', 'price' => 35000, 'is_featured' => true],
            ['category_id' => $kopi->id, 'name' => 'Latte', 'description' => 'Espresso dengan susu steamed yang lembut', 'price' => 38000, 'is_featured' => true],
            ['category_id' => $kopi->id, 'name' => 'Cold Brew', 'description' => 'Kopi seduh dingin 12 jam dengan rasa smooth', 'price' => 40000, 'is_featured' => true],
            ['category_id' => $kopi->id, 'name' => 'Mocha', 'description' => 'Perpaduan espresso, cokelat, dan susu', 'price' => 42000],
            ['category_id' => $kopi->id, 'name' => 'Manual Brew V60', 'description' => 'Kopi single origin seduh manual', 'price' => 45000],
            ['category_id' => $nonKopi->id, 'name' => 'Matcha Latte', 'description' => 'Matcha premium dengan steamed milk', 'price' => 38000],
            ['category_id' => $nonKopi->id, 'name' => 'Chocolate', 'description' => 'Minuman cokelat panas/dingin', 'price' => 32000],
            ['category_id' => $nonKopi->id, 'name' => 'Thai Tea', 'description' => 'Teh Thailand creamy dengan susu', 'price' => 30000],
            ['category_id' => $makanan->id, 'name' => 'Nasi Goreng Spesial', 'description' => 'Nasi goreng dengan telur, ayam, dan acar', 'price' => 45000],
            ['category_id' => $makanan->id, 'name' => 'Sandwich Roast Beef', 'description' => 'Roti panggang dengan daging sapi panggang', 'price' => 40000],
            ['category_id' => $makanan->id, 'name' => 'French Fries', 'description' => 'Kentang goreng renyah dengan saus pilihan', 'price' => 25000],
            ['category_id' => $dessert->id, 'name' => 'Cheesecake', 'description' => 'Cheesecake New York style, creamy dan lembut', 'price' => 35000, 'is_featured' => true],
            ['category_id' => $dessert->id, 'name' => 'Banana Pancake', 'description' => 'Pancake lembut dengan pisang dan madu', 'price' => 30000],
            ['category_id' => $dessert->id, 'name' => 'Tiramisu', 'description' => 'Dessert Italia klasik dengan kopi dan mascarpone', 'price' => 38000],
        ];

        foreach ($menuItems as $item) {
            Menu::create($item);
        }

        $articles = [
            [
                'user_id' => $user->id,
                'title' => 'Sejarah Kopi Nusantara yang Mendunia',
                'excerpt' => 'Jelajahi perjalanan kopi Indonesia dari masa kolonial hingga menjadi favorit dunia.',
                'content' => "<p>Indonesia dikenal sebagai salah satu produsen kopi terbaik di dunia. Kopi Nusantara memiliki sejarah panjang yang dimulai sejak era kolonial Belanda.</p><p>Dari Aceh hingga Papua, setiap daerah memiliki karakteristik kopi yang unik dan berbeda. Kopi Gayo dikenal dengan body yang berat dan acidity rendah, sementara Kopi Flores memiliki aroma floral yang khas.</p><p>Saat ini, kopi spesialti Indonesia semakin mendapat pengakuan internasional. Banyak barista dunia menggunakan biji kopi Indonesia sebagai andalan mereka.</p>",
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Tips Menyeduh Kopi yang Sempurna di Rumah',
                'excerpt' => 'Tidak perlu jadi barista untuk menikmati kopi enak. Ikuti tips berikut.',
                'content' => "<p>Menyeduh kopi yang enak di rumah sebenarnya tidak sesulit yang dibayangkan. Kuncinya ada pada beberapa hal dasar.</p><p>Pertama, gunakan biji kopi segar dan giling sesaat sebelum menyeduh. Kedua, perhatikan rasio kopi dan air yang tepat (1:16 adalah rasio standar yang baik). Ketiga, suhu air juga penting, idealnya sekitar 90-96 derajat Celcius.</p><p>Dengan alat sederhana seperti V60 atau French press, siapa pun bisa menyeduh kopi yang lezat.</p>",
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Manfaat Kopi untuk Kesehatan',
                'excerpt' => 'Kopi bukan hanya nikmat, tapi juga memiliki berbagai manfaat kesehatan.',
                'content' => "<p>Studi terbaru menunjukkan bahwa konsumsi kopi secara moderat memiliki banyak manfaat kesehatan. Kopi kaya akan antioksidan yang membantu melawan radikal bebas.</p><p>Beberapa manfaat kopi antara lain: meningkatkan fungsi otak, membantu pembakaran lemak, menurunkan risiko penyakit Parkinson dan Alzheimer, serta melindungi kesehatan hati.</p><p>Tentu saja, konsumsi kopi yang berlebihan tetap tidak dianjurkan. Dua hingga tiga cangkir per hari adalah jumlah yang ideal.</p>",
                'is_published' => true,
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($articles as $article) {
            Blog::create($article);
        }
    }
}
