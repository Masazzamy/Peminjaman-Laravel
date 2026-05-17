<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            [
                'nama_barang' => 'Laptop ASUS VivoBook',
                'kode_barang' => 'LPT-001',
                'stok'        => 5,
            ],
            [
                'nama_barang' => 'Proyektor Epson',
                'kode_barang' => 'PRY-001',
                'stok'        => 3,
            ],
            [
                'nama_barang' => 'Kamera DSLR Canon',
                'kode_barang' => 'KMR-001',
                'stok'        => 4,
            ],
            [
                'nama_barang' => 'Tripod Kamera',
                'kode_barang' => 'TRP-001',
                'stok'        => 6,
            ],
            [
                'nama_barang' => 'Mikrofon Condenser',
                'kode_barang' => 'MKR-001',
                'stok'        => 8,
            ],
            [
                'nama_barang' => 'Headset Gaming',
                'kode_barang' => 'HDT-001',
                'stok'        => 10,
            ],
            [
                'nama_barang' => 'Flash Disk 64GB',
                'kode_barang' => 'FLD-001',
                'stok'        => 15,
            ],
            [
                'nama_barang' => 'External Harddisk 1TB',
                'kode_barang' => 'HDD-001',
                'stok'        => 7,
            ],
            [
                'nama_barang' => 'Mouse Wireless Logitech',
                'kode_barang' => 'MSE-001',
                'stok'        => 12,
            ],
            [
                'nama_barang' => 'Keyboard Mechanical',
                'kode_barang' => 'KBD-001',
                'stok'        => 9,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
