<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Categories ─────────────────────────────────────────────
        DB::table('categories')->insertOrIgnore([
            ['id' => 1, 'name' => 'Entry',       'description' => 'Great 1080p gaming on a budget'],
            ['id' => 2, 'name' => 'Mid-Range',   'description' => 'Smooth 1440p gaming at a sensible price'],
            ['id' => 3, 'name' => 'Ultra',        'description' => 'No-compromise 4K gaming rigs'],
            ['id' => 4, 'name' => 'Workstation',  'description' => 'Dual-purpose creation + gaming powerhouses'],
        ]);

        // ── Admin user ─────────────────────────────────────────────
        DB::table('users')->insertOrIgnore([[
            'username'       => 'admin',
            'email'          => 'admin@levitasgaming.com',
            'password'       => Hash::make('Admin@Levitas1!'),
            'role'           => 1,
            'full_name'      => 'Site Admin',
            'email_verified' => true,
            'is_active'      => true,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]]);

        // ── Sample products ────────────────────────────────────────
        $products = [
            // Ultra
            ['model_name' => 'TITAN X Pro',    'category_id' => 3, 'cpu' => 'AMD Ryzen 9 9950X',                    'gpu' => 'NVIDIA GeForce RTX 5090',    'ram' => '64GB DDR5-6400 (2×32GB)',   'storage' => '4TB Samsung 990 Pro NVMe',    'price' => 4799.99, 'old_price' => 5299.99, 'image_url' => 'assets/pc_titan.png',   'stock_quantity' => 8,  'is_featured' => true],
            ['model_name' => 'ZENITH Elite',   'category_id' => 3, 'cpu' => 'Intel Core i9-14900KS',               'gpu' => 'NVIDIA GeForce RTX 5090',    'ram' => '96GB DDR5-7200 (2×48GB)',   'storage' => '2TB Seagate FireCuda + 4TB WD Black NVMe', 'price' => 6799.99, 'old_price' => 7499.99, 'image_url' => 'assets/pc_nova.png',    'stock_quantity' => 4,  'is_featured' => true],
            ['model_name' => 'PHANTOM Ultra',  'category_id' => 3, 'cpu' => 'AMD Ryzen 9 9900X',                    'gpu' => 'NVIDIA GeForce RTX 5080',    'ram' => '32GB DDR5-6000 (2×16GB)',   'storage' => '2TB WD Black SN850X NVMe',    'price' => 3499.99, 'old_price' => null,    'image_url' => 'assets/pc_phantom.png', 'stock_quantity' => 12, 'is_featured' => true],
            // Workstation
            ['model_name' => 'NOVA Creator',   'category_id' => 4, 'cpu' => 'Intel Core i9-14900K',                 'gpu' => 'NVIDIA GeForce RTX 4090',    'ram' => '128GB DDR5-5600 (4×32GB)', 'storage' => '2TB Samsung 990 Pro + 6TB Seagate NVMe',  'price' => 5999.99, 'old_price' => null,    'image_url' => 'assets/pc_nova.png',    'stock_quantity' => 5,  'is_featured' => true],
            ['model_name' => 'FORGE Pro WS',   'category_id' => 4, 'cpu' => 'AMD Ryzen Threadripper PRO 7985WX',    'gpu' => 'NVIDIA RTX 4000 Ada',        'ram' => '256GB DDR5 ECC (8×32GB)',   'storage' => '8TB NVMe RAID-0',            'price' => 9499.99, 'old_price' => null,    'image_url' => 'assets/pc_titan.png',   'stock_quantity' => 2,  'is_featured' => false],
            // Mid-Range
            ['model_name' => 'PULSE Mid',      'category_id' => 2, 'cpu' => 'AMD Ryzen 7 7800X3D',                  'gpu' => 'NVIDIA GeForce RTX 4070 Super','ram' => '32GB DDR5-6000 (2×16GB)',  'storage' => '1TB WD Black SN850X NVMe',    'price' => 1799.99, 'old_price' => 2199.99, 'image_url' => 'assets/pc_titan.png',   'stock_quantity' => 22, 'is_featured' => true],
            ['model_name' => 'SPARK 1440',     'category_id' => 2, 'cpu' => 'Intel Core i7-14700K',                 'gpu' => 'NVIDIA GeForce RTX 4070 Ti Super','ram' => '32GB DDR5-5600 (2×16GB)','storage' => '2TB Samsung 980 Pro NVMe',   'price' => 2099.99, 'old_price' => null,    'image_url' => 'assets/pc_phantom.png', 'stock_quantity' => 15, 'is_featured' => false],
            ['model_name' => 'VECTOR Mid',     'category_id' => 2, 'cpu' => 'AMD Ryzen 7 7700X',                    'gpu' => 'AMD Radeon RX 7900 GRE',     'ram' => '32GB DDR5-5200 (2×16GB)',  'storage' => '1TB Seagate FireCuda NVMe',   'price' => 1649.99, 'old_price' => 1899.99, 'image_url' => 'assets/pc_nova.png',    'stock_quantity' => 18, 'is_featured' => false],
            // Entry
            ['model_name' => 'ORBIT Entry',    'category_id' => 1, 'cpu' => 'AMD Ryzen 5 7600X',                    'gpu' => 'NVIDIA GeForce RTX 4060 Ti', 'ram' => '16GB DDR5-5200 (2×8GB)',   'storage' => '1TB WD Black SN770 NVMe',     'price' => 1199.99, 'old_price' => null,    'image_url' => 'assets/pc_phantom.png', 'stock_quantity' => 35, 'is_featured' => true],
            ['model_name' => 'LAUNCH Starter', 'category_id' => 1, 'cpu' => 'Intel Core i5-14600K',                 'gpu' => 'NVIDIA GeForce RTX 4060',    'ram' => '16GB DDR5-4800 (2×8GB)',   'storage' => '500GB Samsung 980 NVMe',      'price' =>  949.99, 'old_price' => 1099.99, 'image_url' => 'assets/pc_titan.png',   'stock_quantity' => 40, 'is_featured' => false],
        ];

        foreach ($products as $p) {
            DB::table('products')->insertOrIgnore(array_merge($p, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
