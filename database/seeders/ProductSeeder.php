<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            ['nama' => 'Laptop Gaming', 'harga' => 8500000, 'gambar_url' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Mouse RGB', 'harga' => 150000, 'gambar_url' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Keyboard Mechanical', 'harga' => 450000, 'gambar_url' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Headset Gaming', 'harga' => 350000, 'gambar_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Monitor Gaming', 'harga' => 2500000, 'gambar_url' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Printer Epson', 'harga' => 1800000, 'gambar_url' => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Speaker Bluetooth', 'harga' => 300000, 'gambar_url' => 'https://images.unsplash.com/photo-1589003077984-894e133dabab?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Kamera Canon', 'harga' => 6500000, 'gambar_url' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'SSD 1TB', 'harga' => 1200000, 'gambar_url' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'RAM 16GB', 'harga' => 900000, 'gambar_url' => 'https://images.unsplash.com/photo-1562976540-1502c2145186?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Smartphone Samsung', 'harga' => 4200000, 'gambar_url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Tablet Android', 'harga' => 3500000, 'gambar_url' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Smartwatch', 'harga' => 700000, 'gambar_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Webcam HD', 'harga' => 250000, 'gambar_url' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Power Bank', 'harga' => 180000, 'gambar_url' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Router WiFi', 'harga' => 500000, 'gambar_url' => 'https://images.unsplash.com/photo-1647427060118-4911c9821b82?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Flashdisk 64GB', 'harga' => 95000, 'gambar_url' => 'https://images.unsplash.com/photo-1587033411391-5d9e51cce126?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Microphone Gaming', 'harga' => 450000, 'gambar_url' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Kipas Laptop', 'harga' => 120000, 'gambar_url' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'PlayStation 5', 'harga' => 9500000, 'gambar_url' => 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Drone Kamera', 'harga' => 5500000, 'gambar_url' => 'https://images.unsplash.com/photo-1473968512647-3e447244af8f?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'TV LED Samsung', 'harga' => 4200000, 'gambar_url' => 'https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Laptop Acer Aspire', 'harga' => 6700000, 'gambar_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'iPhone 14 Pro', 'harga' => 14500000, 'gambar_url' => 'https://images.unsplash.com/photo-1678685888221-cda773a3dcdb?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Xbox Series X', 'harga' => 8200000, 'gambar_url' => 'https://images.unsplash.com/photo-1621259182978-fbf93132d53d?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Nintendo Switch', 'harga' => 4300000, 'gambar_url' => 'https://images.unsplash.com/photo-1578303512597-81e6cc155b3e?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Kamera Sony', 'harga' => 7600000, 'gambar_url' => 'https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Harddisk External 2TB', 'harga' => 1300000, 'gambar_url' => 'https://images.unsplash.com/photo-1531492746076-161ca9bcad58?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Kursi Gaming', 'harga' => 2100000, 'gambar_url' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Meja Gaming', 'harga' => 1800000, 'gambar_url' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Proyektor Mini', 'harga' => 2500000, 'gambar_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'MacBook Air', 'harga' => 15500000, 'gambar_url' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'AirPods Pro', 'harga' => 3200000, 'gambar_url' => 'https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Samsung Galaxy Tab', 'harga' => 5800000, 'gambar_url' => 'https://images.unsplash.com/photo-1585790050230-5dd28404ccb9?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Keyboard Wireless', 'harga' => 275000, 'gambar_url' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Mouse Wireless', 'harga' => 220000, 'gambar_url' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Speaker Gaming RGB', 'harga' => 480000, 'gambar_url' => 'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'CCTV Wireless', 'harga' => 900000, 'gambar_url' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Elektronik'],
            ['nama' => 'Lampu LED RGB', 'harga' => 150000, 'gambar_url' => 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
            ['nama' => 'Joystick PS5', 'harga' => 950000, 'gambar_url' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?auto=format&fit=crop&w=800&q=80', 'kategori' => 'Aksesoris'],
        ];

        foreach ($produk as $item) {
            Product::create([
                'nama' => $item['nama'],
                'deskripsi' => 'Produk ' . $item['nama'] . ' kualitas terbaik dengan harga terjangkau.',
                'harga' => $item['harga'],
                'stok' => 99,
                'gambar' => $item['gambar_url'],
                'kategori' => $item['kategori'],
            ]);
        }
    }
}