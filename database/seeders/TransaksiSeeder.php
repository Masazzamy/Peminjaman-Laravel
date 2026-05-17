<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $transaksis = [
            [
                'user_id'        => 1,
                'barang_id'      => 1,
                'nama_barang'    => 'Laptop ASUS VivoBook',
                'tanggal_pinjam' => '2026-05-01',
                'tanggal_kembali'=> '2026-05-05',
                'status'         => 'dikembalikan',
            ],
            [
                'user_id'        => 1,
                'barang_id'      => 2,
                'nama_barang'    => 'Proyektor Epson',
                'tanggal_pinjam' => '2026-05-03',
                'tanggal_kembali'=> '2026-05-06',
                'status'         => 'dikembalikan',
            ],
            [
                'user_id'        => 1,
                'barang_id'      => 3,
                'nama_barang'    => 'Kamera DSLR Canon',
                'tanggal_pinjam' => '2026-05-07',
                'tanggal_kembali'=> null,
                'status'         => 'dipinjam',
            ],
            [
                'user_id'        => 1,
                'barang_id'      => 5,
                'nama_barang'    => 'Mikrofon Condenser',
                'tanggal_pinjam' => '2026-05-10',
                'tanggal_kembali'=> null,
                'status'         => 'dipinjam',
            ],
            [
                'user_id'        => 1,
                'barang_id'      => 6,
                'nama_barang'    => 'Headset Gaming',
                'tanggal_pinjam' => '2026-05-12',
                'tanggal_kembali'=> '2026-05-14',
                'status'         => 'dikembalikan',
            ],
        ];

        foreach ($transaksis as $transaksi) {
            Transaksi::create($transaksi);
        }
    }
}
