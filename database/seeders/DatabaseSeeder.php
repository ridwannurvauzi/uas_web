<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin.malleun@gmail.com'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234560001',
                'address' => 'Jl. Melati Raya No. 12, Bandung',
            ]
        );

        $buyer = User::updateOrCreate(
            ['email' => 'customer.malleun@gmail.com'],
            [
                'name' => 'Nadia Pratiwi',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'phone' => '082134567890',
                'address' => 'Jl. Anggrek No. 18, Jakarta Selatan',
            ]
        );

        $categories = collect([
            ['name' => 'Elektronik', 'description' => 'Produk teknologi dan aksesoris.'],
            ['name' => 'Fashion', 'description' => 'Pakaian dan perlengkapan harian.'],
            ['name' => 'Rumah Tangga', 'description' => 'Produk kebutuhan rumah.'],
            ['name' => 'Kecantikan', 'description' => 'Perawatan diri sederhana.'],
            ['name' => 'Makanan', 'description' => 'Produk makanan ringan dan kebutuhan harian.'],
        ])->map(function ($item) {
            return Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                ['name' => $item['name'], 'description' => $item['description']]
            );
        })->keyBy('name');



        $suppliers = collect([
            ['name' => 'PT Sumber Elektronik Nusantara', 'phone' => '081200000101', 'email' => 'sales@sumber-elektronik.test', 'address' => 'Jl. Industri Elektronik No. 5, Bandung'],
            ['name' => 'CV Fashion Makmur', 'phone' => '081200000102', 'email' => 'admin@fashionmakmur.test', 'address' => 'Jl. Tekstil Raya No. 11, Jakarta'],
            ['name' => 'UD Rumah Sejahtera', 'phone' => '081200000103', 'email' => 'kontak@rumahsejahtera.test', 'address' => 'Jl. Gudang Utama No. 8, Surabaya'],
            ['name' => 'PT Beauty Care Indonesia', 'phone' => '081200000104', 'email' => 'order@beautycare.test', 'address' => 'Jl. Kosmetik No. 21, Tangerang'],
            ['name' => 'CV Pangan Harian', 'phone' => '081200000105', 'email' => 'info@panganharian.test', 'address' => 'Jl. Distribusi Pangan No. 3, Yogyakarta'],
        ])->map(function ($item) {
            return Supplier::updateOrCreate(
                ['email' => $item['email']],
                $item
            );
        })->keyBy('name');

        $products = [
            ['Elektronik', 'Mouse Wireless Pro', 'Mouse wireless responsif untuk kerja, kuliah, dan gaming ringan.', 85000, 25, 'https://images.unsplash.com/photo-1527814050087-3793815479db?q=80&w=900&auto=format&fit=crop'],
            ['Elektronik', 'Keyboard Compact', 'Keyboard ringkas dengan tombol nyaman untuk produktivitas harian.', 175000, 16, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?q=80&w=900&auto=format&fit=crop'],
            ['Fashion', 'Kaos Basic Cotton', 'Kaos cotton basic dengan bahan adem dan potongan kasual.', 59000, 50, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=900&auto=format&fit=crop'],
            ['Fashion', 'Totebag Canvas', 'Totebag canvas kuat untuk sekolah, kerja, dan belanja.', 45000, 40, 'https://images.unsplash.com/photo-1591561954557-26941169b49e?q=80&w=900&auto=format&fit=crop'],
            ['Rumah Tangga', 'Botol Minum Stainless', 'Botol minum stainless tahan lama dengan desain minimalis.', 72000, 30, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=900&auto=format&fit=crop'],
            ['Rumah Tangga', 'Lampu Meja Minimalis', 'Lampu meja untuk belajar dan bekerja dengan desain sederhana.', 99000, 13, 'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?q=80&w=900&auto=format&fit=crop'],
            ['Kecantikan', 'Facial Wash Gentle', 'Sabun wajah lembut untuk penggunaan harian.', 38000, 60, 'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?q=80&w=900&auto=format&fit=crop'],
            ['Kecantikan', 'Hand Cream Travel', 'Hand cream ukuran travel dengan aroma ringan.', 32000, 32, 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?q=80&w=900&auto=format&fit=crop'],
            ['Makanan', 'Kopi Susu Botol', 'Kopi susu botol rasa creamy untuk teman kerja.', 18000, 80, 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?q=80&w=900&auto=format&fit=crop'],
            ['Makanan', 'Cookies Cokelat', 'Cookies cokelat renyah untuk camilan keluarga.', 27000, 55, 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?q=80&w=900&auto=format&fit=crop'],
        ];

        $supplierByCategory = [
            'Elektronik' => 'PT Sumber Elektronik Nusantara',
            'Fashion' => 'CV Fashion Makmur',
            'Rumah Tangga' => 'UD Rumah Sejahtera',
            'Kecantikan' => 'PT Beauty Care Indonesia',
            'Makanan' => 'CV Pangan Harian',
        ];

        foreach ($products as [$categoryName, $name, $description, $price, $stock, $image]) {
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'supplier_id' => $suppliers[$supplierByCategory[$categoryName]]->id,
                    'name' => $name,
                    'description' => $description,
                    'purchase_price' => $price * 0.75,
                    'price' => $price,
                    'stock' => $stock,
                    'image_url' => $image,
                    'is_active' => true,
                ]
            );
        }

        if (Order::count() === 0) {
            $initialProduct = Product::first();
            $order = Order::create([
                'user_id' => $buyer->id,
                'order_number' => 'ME-2026-0001',
                'status' => 'processing',
                'subtotal' => $initialProduct->price * 2,
                'shipping_cost' => 10000,
                'grand_total' => ($initialProduct->price * 2) + 10000,
                'payment_method' => 'cod',
                'buyer_name' => $buyer->name,
                'buyer_phone' => $buyer->phone,
                'shipping_address' => $buyer->address,
                'note' => 'Tolong dikirim sore hari.',
            ]);

            $order->items()->create([
                'product_id' => $initialProduct->id,
                'product_name' => $initialProduct->name,
                'price' => $initialProduct->price,
                'quantity' => 2,
                'total' => $initialProduct->price * 2,
            ]);
        }
    }
}
