<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin / Mitra Dummy
        $admin = User::firstOrCreate(
            ['email' => 'admin@foodland.id'],
            [
                'name' => 'Admin foodLand',
                'password' => bcrypt('password123'),
                'store_name' => 'Warung foodLand',
                'phone' => '081234567890',
                'store_address' => 'Jl. Kaliurang Km 5, Yogyakarta',
                'open_time' => '08:00',
                'close_time' => '21:00',
            ]
        );

        // 2. Menu Diskon Dummy
        $menu1 = Menu::create([
            'user_id' => $admin->id,
            'name' => 'Nasi Goreng Spesial',
            'category' => 'Makanan Berat',
            'description' => 'Nasi goreng dengan ayam suwir, telur mata sapi, dan kerupuk. Diskon tutup warung.',
            'original_price' => 25000,
            'discount_price' => 15000,
            'stock' => 8,
            'is_active' => true,
        ]);

        $menu2 = Menu::create([
            'user_id' => $admin->id,
            'name' => 'Paket Roti Sobek Coklat',
            'category' => 'Roti & Kue',
            'description' => 'Roti sobek lembut isi coklat lumer, produksi hari ini.',
            'original_price' => 20000,
            'discount_price' => 10000,
            'stock' => 5,
            'is_active' => true,
        ]);

        // 3. Pesanan & QR Dummy
        $order = Order::create([
            'user_id' => $admin->id,
            'menu_id' => $menu1->id,
            'order_code' => 'FL-2026-001',
            'customer_name' => 'Budi Santoso',
            'quantity' => 2,
            'total_price' => 30000,
            'status' => 'on_delivery',
            'courier_name' => 'Andi Kurir',
            'delivery_status' => 'Sedang diantar ke lokasi',
        ]);

        // 4. Ulasan Customer Dummy
        Review::create([
            'order_id' => $order->id,
            'menu_id' => $menu1->id,
            'customer_name' => 'Budi Santoso',
            'rating' => 5,
            'comment' => 'Makanannya masih hangat dan porsinya banyak. Mantap banget diskonnya!',
        ]);
    }
}