<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HariSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('haris')->insert([
            [
                'nama_hari' => 'Senin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_hari' => 'Selasa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_hari' => 'Rabu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_hari' => 'Kamis',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_hari' => 'Jumat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_hari' => 'Sabtu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_hari' => 'Minggu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
