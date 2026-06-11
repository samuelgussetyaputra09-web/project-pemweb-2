<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::insert([
            [
                'kategori_id' => 1,
                'nama_menu' => 'Nasi Goreng Spesial',
                'deskripsi' => 'Nasi goreng dengan telur dan ayam',
                'harga' => 18000,
                'stok' => 50,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori_id' => 1,
                'nama_menu' => 'Ayam Geprek',
                'deskripsi' => 'Ayam geprek sambal pedas',
                'harga' => 20000,
                'stok' => 40,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori_id' => 2,
                'nama_menu' => 'Es Teh Manis',
                'deskripsi' => 'Teh manis dingin',
                'harga' => 5000,
                'stok' => 100,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori_id' => 2,
                'nama_menu' => 'Jus Alpukat',
                'deskripsi' => 'Jus alpukat segar',
                'harga' => 12000,
                'stok' => 30,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori_id' => 3,
                'nama_menu' => 'Es Krim Coklat',
                'deskripsi' => 'Es krim rasa coklat',
                'harga' => 10000,
                'stok' => 20,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}