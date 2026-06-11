<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesanan;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        Pesanan::insert([
            [
                'user_id' => 1,
                'tanggal_pesan' => now(),
                'total_harga' => 35000,
                'status' => 'Selesai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'tanggal_pesan' => now(),
                'total_harga' => 25000,
                'status' => 'Diproses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
