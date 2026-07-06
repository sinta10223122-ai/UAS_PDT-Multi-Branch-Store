<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Indomie Goreng',
                'kategori'    => 'Makanan',
                'deskripsi'   => 'Mie instan goreng',
                'harga'       => 3500,
                'satuan'      => 'Bungkus',
                'status'      => true
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Kopi Kapal Api',
                'kategori'    => 'Minuman',
                'deskripsi'   => 'Kopi hitam bubuk',
                'harga'       => 1500,
                'satuan'      => 'Sachet',
                'status'      => true
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Sabun Lifebuoy',
                'kategori'    => 'Kebutuhan Harian',
                'deskripsi'   => 'Sabun mandi batang',
                'harga'       => 4000,
                'satuan'      => 'Pcs',
                'status'      => true
            ]
        ];

        $databases = ['pgsql_cabang1', 'pgsql_cabang2', 'pgsql_cabang3'];

        foreach ($databases as $db) {
            foreach ($barangs as $barang) {
                \App\Models\Barang::on($db)->updateOrCreate(
                    ['kode_barang' => $barang['kode_barang']], // Check if exists
                    $barang
                );
            }
        }
    }
}
