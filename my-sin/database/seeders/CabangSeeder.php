<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CabangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cabangs = [
            [
                'kode_cabang' => 'CBG01',
                'nama_cabang' => 'Cabang Jakarta',
                'alamat'      => 'Jl. Sudirman No. 1',
                'telepon'     => '021-1234567',
                'email'       => 'jakarta@cabang.com',
                'status'      => true
            ],
            [
                'kode_cabang' => 'CBG02',
                'nama_cabang' => 'Cabang Bandung',
                'alamat'      => 'Jl. Asia Afrika No. 2',
                'telepon'     => '022-7654321',
                'email'       => 'bandung@cabang.com',
                'status'      => true
            ],
            [
                'kode_cabang' => 'CBG03',
                'nama_cabang' => 'Cabang Surabaya',
                'alamat'      => 'Jl. Pemuda No. 3',
                'telepon'     => '031-1122334',
                'email'       => 'surabaya@cabang.com',
                'status'      => true
            ]
        ];

        $databases = ['pgsql_cabang1', 'pgsql_cabang2', 'pgsql_cabang3'];

        foreach ($databases as $db) {
            foreach ($cabangs as $cabang) {
                \App\Models\Cabang::on($db)->updateOrCreate(
                    ['kode_cabang' => $cabang['kode_cabang']], // Check if exists
                    $cabang
                );
            }
        }
    }
}
