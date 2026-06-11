<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pembayaran;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        Pembayaran::insert([
            [
                'pesanan_id' => 1,
                'metode' => 'Tunai',
                'jumlah_bayar' => 50000,
                'kembalian' => 15000,
                'status' => 'Lunas',
                'tanggal_bayar' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
