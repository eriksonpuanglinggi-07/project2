<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $foto = fn ($id) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=800&q=80";

        // [nama, harga, stok, kategori, id foto unsplash (null = tanpa foto), deskripsi khusus (opsional)]
        $data = [
            ['Laptop Gaming', 8500000, 99, 'Elektronik', 'photo-1496181133206-80ce9b88a853'],
            ['Mouse RGB', 500000, 94, 'Aksesoris', 'photo-1527814050087-3793815479db'],
            ['Keyboard Mechanical', 450000, 95, 'Aksesoris', 'photo-1511467687858-23d96c32e4ae'],
            ['Headset Gaming', 350000, 98, 'Aksesoris', 'photo-1505740420928-5e560c06d30e'],
            ['Monitor Gaming', 2500000, 99, 'Elektronik', 'photo-1527443224154-c4a3942d3acf'],
            ['Printer hp', 1800000, 99, 'Elektronik', 'photo-1612815154858-60aa4c59eaa6', 'Produk Printer Epson kualitas terbaik dengan harga terjangkau.'],
            ['Speaker Bluetooth', 300000, 99, 'Aksesoris', 'photo-1589003077984-894e133dabab'],
            ['Kamera Canon', 6500000, 99, 'Elektronik', 'photo-1516035069371-29a1b244cc32'],
            ['SSD 1TB', 1200000, 99, 'Elektronik', 'photo-1591488320449-011701bb6704'],
            ['RAM 16GB', 900000, 99, 'Elektronik', 'photo-1562976540-1502c2145186'],
            ['Smartphone Samsung', 4200000, 99, 'Elektronik', 'photo-1511707171634-5f897ff02aa9'],
            ['Tablet Android', 3500000, 99, 'Elektronik', 'photo-1544244015-0df4b3ffc6b0'],
            ['Smartwatch', 700000, 99, 'Aksesoris', 'photo-1523275335684-37898b6baf30'],
            ['Webcam HD', 250000, 99, 'Aksesoris', 'photo-1587825140708-dfaf72ae4b04'],
            ['Power Bank', 180000, 99, 'Aksesoris', 'photo-1609091839311-d5365f9ff1c5'],
            ['Router WiFi', 500000, 99, 'Elektronik', 'photo-1647427060118-4911c9821b82'],
            ['Flashdisk 64GB', 95000, 99, 'Aksesoris', 'photo-1587033411391-5d9e51cce126'],
            ['Microphone Gaming', 450000, 99, 'Aksesoris', null],
            ['Kipas Laptop', 120000, 99, 'Aksesoris', 'photo-1587202372775-e229f172b9d7'],
            ['PlayStation 5', 9500000, 99, 'Elektronik', 'photo-1606813907291-d86efa9b94db'],
            ['Drone Kamera', 5500000, 99, 'Elektronik', 'photo-1473968512647-3e447244af8f'],
            ['TV LED Samsung', 4200000, 99, 'Elektronik', 'photo-1593784991095-a205069470b6'],
            ['Laptop Acer Aspire', 6700000, 99, 'Elektronik', 'photo-1498050108023-c5249f4df085'],
            ['iPhone 14 Pro', 14500000, 99, 'Elektronik', 'photo-1678685888221-cda773a3dcdb'],
            ['Xbox Series X', 8200000, 99, 'Elektronik', 'photo-1621259182978-fbf93132d53d'],
            ['Nintendo Switch', 4300000, 1000, 'Elektronik', 'photo-1578303512597-81e6cc155b3e'],
            ['Kamera Sony', 7600000, 99, 'Elektronik', 'photo-1510127034890-ba27508e9f1c'],
            ['Harddisk External 2TB', 1300000, 99, 'Elektronik', 'photo-1531492746076-161ca9bcad58'],
            ['Proyektor Mini', 2500000, 99, 'Elektronik', 'photo-1516321318423-f06f85e504b3'],
            ['MacBook Air', 15500000, 99, 'Elektronik', 'photo-1515879218367-8466d910aaa4'],
            ['AirPods Pro', 3200000, 99, 'Aksesoris', 'photo-1600294037681-c80b4cb5b434'],
            ['Samsung Galaxy Tab', 5800000, 99, 'Elektronik', 'photo-1585790050230-5dd28404ccb9'],
            ['Keyboard Wireless', 275000, 99, 'Aksesoris', 'photo-1517694712202-14dd9538aa97'],
            ['Mouse Wireless', 220000, 99, 'Aksesoris', 'photo-1615663245857-ac93bb7c39e7'],
            ['Speaker Gaming RGB', 480000, 99, 'Aksesoris', 'photo-1545454675-3531b543be5d'],
            ['CCTV Wireless', 900000, 99, 'Elektronik', 'photo-1558002038-1055907df827'],
            ['Lampu LED RGB', 150000, 99, 'Aksesoris', 'photo-1516321497487-e288fb19713f'],
            ['Joystick PS5', 950000, 99, 'Aksesoris', 'photo-1606144042614-b2417e99c4e3'],
            ['motor listrik', 10000000, 99, 'lain lain', null, 'harga murah meriah'],
            ['komputer gaming', 20000000, 99, 'lain lain', null, 'murah dan cepat'],
            ['kursi gaming', 5000000, 100, 'Aksesoris', null, 'amanah'],
            ['LCD', 500000, 1000, 'lain lain', null, 'Kuat Dan Tahan Air'],
        ];

        $sudahAda = DB::table('products')->pluck('nama')->all();
        $now = now();
        $rows = [];

        foreach ($data as $p) {
            // Lewati produk yang namanya sudah ada, jangan hapus apa pun
            if (in_array($p[0], $sudahAda, true)) {
                continue;
            }

            $rows[] = [
                'nama'       => $p[0],
                'deskripsi'  => $p[5] ?? "Produk {$p[0]} kualitas terbaik dengan harga terjangkau.",
                'harga'      => $p[1],
                'stok'       => $p[2],
                'gambar'     => $p[4] ? $foto($p[4]) : null,
                'kategori'   => $p[3],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($rows)) {
            DB::table('products')->insert($rows);
        }
    }

    public function down(): void
    {
        // dikosongkan sengaja agar rollback tidak menghapus data produk
    }
};
