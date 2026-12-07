<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('tb_produk')->truncate();
        DB::table('tb_kategori')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('tb_kategori')->insert([
            [
                'id_kategori' => 1,
                'nama_kategori' => 'Elektronik',
                'deskripsi' => 'Perangkat elektronik rumah tangga dan hiburan berkualitas tinggi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kategori' => 2,
                'nama_kategori' => 'Rumah Tangga',
                'deskripsi' => 'Perlengkapan kebersihan dan kebutuhan sehari-hari di rumah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kategori' => 3,
                'nama_kategori' => 'Komputer & Aksesoris',
                'deskripsi' => 'Laptop, keyboard, dan periferal penunjang produktivitas kerja',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_kategori' => 4,
                'nama_kategori' => 'Furnitur Kantor',
                'deskripsi' => 'Meja dan kursi ergonomis untuk ruang kerja modern',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('tb_produk')->insert([
            [
                'kode_produk' => 'BRG-001',
                'nama_produk' => 'Smart TV Samsung 24 Inch',
                'harga' => 1850000,
                'deskripsi_produk' => 'Smart TV LED 24 inci resolusi HD dengan dukungan konektivitas HDMI, USB, dan aplikasi streaming.',
                'stok' => 25,
                'gambar' => 'images/produk/smart-tv.svg',
                'kategori_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-002',
                'nama_produk' => 'Charger Apple 20W USB-C',
                'harga' => 350000,
                'deskripsi_produk' => 'Adaptor pengisian cepat 20W USB-C kompatibel untuk perangkat iPhone dan iPad.',
                'stok' => 60,
                'gambar' => 'images/produk/charger-apple.svg',
                'kategori_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-003',
                'nama_produk' => 'Sapu Ijuk Premium',
                'harga' => 45000,
                'deskripsi_produk' => 'Sapu ijuk pilihan dengan gagang kayu ringan dan kuat untuk membersihkan lantai rumah.',
                'stok' => 120,
                'gambar' => 'images/produk/sapu-ijuk.svg',
                'kategori_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-004',
                'nama_produk' => 'Laptop ASUS VivoBook 14',
                'harga' => 8450000,
                'deskripsi_produk' => 'Laptop tipis dengan prosesor Intel Core i5, RAM 16GB, dan penyimpanan SSD NVMe 512GB.',
                'stok' => 12,
                'gambar' => 'images/produk/laptop-asus.svg',
                'kategori_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-005',
                'nama_produk' => 'Headphone Wireless Sony',
                'harga' => 1250000,
                'deskripsi_produk' => 'Headphone nirkabel dengan fitur peredam bising aktif dan daya tahan baterai hingga 30 jam.',
                'stok' => 30,
                'gambar' => 'images/produk/headphone-sony.svg',
                'kategori_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-006',
                'nama_produk' => 'Blender Philips 2 Liter',
                'harga' => 675000,
                'deskripsi_produk' => 'Blender berkapasitas 2 liter dengan mata pisau stainless steel anti karat dan 5 tingkat kecepatan.',
                'stok' => 40,
                'gambar' => 'images/produk/blender-philips.svg',
                'kategori_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-007',
                'nama_produk' => 'Kursi Kerja Ergonomis',
                'harga' => 1450000,
                'deskripsi_produk' => 'Kursi kerja sandaran jaring (mesh) dengan penyangga pinggang dan tuas hidrolik pengatur ketinggian.',
                'stok' => 18,
                'gambar' => 'images/produk/kursi-kerja.svg',
                'kategori_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'BRG-008',
                'nama_produk' => 'Keyboard Mekanik RGB',
                'harga' => 520000,
                'deskripsi_produk' => 'Keyboard mekanik 87 tombol dengan lampu latar RGB dan switch taktil yang nyaman untuk mengetik.',
                'stok' => 35,
                'gambar' => 'images/produk/keyboard-mekanik.svg',
                'kategori_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
