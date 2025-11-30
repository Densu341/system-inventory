<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\Item;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat data Supplier
        $supplier1 = Supplier::create([
            'nama' => 'PT Sumber Makmur',
            'alamat' => 'Jl. Sudirman No. 123, Jakarta',
            'telepon' => '021-12345678',
            'email' => 'info@sumbermakmur.com',
        ]);

        $supplier2 = Supplier::create([
            'nama' => 'CV Maju Jaya',
            'alamat' => 'Jl. Ahmad Yani No. 45, Surabaya',
            'telepon' => '031-87654321',
            'email' => 'contact@majujaya.com',
        ]);

        $supplier3 = Supplier::create([
            'nama' => 'UD Cahaya Baru',
            'alamat' => 'Jl. Gatot Subroto No. 78, Bandung',
            'telepon' => '022-11223344',
            'email' => 'admin@cahayabaru.com',
        ]);

        // Membuat data Item
        Item::create([
            'nama' => 'Laptop Asus ROG',
            'kode' => 'LPT-001',
            'deskripsi' => 'Laptop gaming dengan spesifikasi tinggi',
            'stok' => 15,
            'harga' => 15000000,
            'supplier_id' => $supplier1->id,
        ]);

        Item::create([
            'nama' => 'Mouse Logitech G502',
            'kode' => 'MSE-001',
            'deskripsi' => 'Mouse gaming dengan sensor presisi tinggi',
            'stok' => 50,
            'harga' => 750000,
            'supplier_id' => $supplier1->id,
        ]);

        Item::create([
            'nama' => 'Keyboard Mechanical',
            'kode' => 'KBD-001',
            'deskripsi' => 'Keyboard mechanical RGB',
            'stok' => 30,
            'harga' => 1200000,
            'supplier_id' => $supplier2->id,
        ]);

        Item::create([
            'nama' => 'Monitor LG 27 inch',
            'kode' => 'MON-001',
            'deskripsi' => 'Monitor IPS Full HD',
            'stok' => 20,
            'harga' => 2500000,
            'supplier_id' => $supplier2->id,
        ]);

        Item::create([
            'nama' => 'Headset Gaming',
            'kode' => 'HDS-001',
            'deskripsi' => 'Headset dengan surround sound 7.1',
            'stok' => 40,
            'harga' => 850000,
            'supplier_id' => $supplier3->id,
        ]);
    }
}
