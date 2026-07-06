<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
    [
        'cabang_id' => 1,
        'nama'      => 'Admin Pusat',
        'username'  => 'admin',
        'password'  => bcrypt('password'),
        'role'      => 'admin'
    ],
    [
        'cabang_id' => 1,
        'nama'      => 'Supervisor',
        'username'  => 'supervisor',
        'password'  => bcrypt('password'),
        'role'      => 'supervisor'
    ],
    [
        'cabang_id' => 1,
        'nama'      => 'Kasir',
        'username'  => 'kasir',
        'password'  => bcrypt('password'),
        'role'      => 'kasir'
    ]
];

        $databases = ['pgsql_cabang1', 'pgsql_cabang2', 'pgsql_cabang3'];

        foreach ($databases as $db) {
            foreach ($users as $user) {
                \App\Models\User::on($db)->updateOrCreate(
                    ['username' => $user['username']], // Check if exists
                    $user
                );
            }
        }
    }
}
