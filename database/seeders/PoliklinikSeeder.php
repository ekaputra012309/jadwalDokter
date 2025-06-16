<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliklinikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('polikliniks')->insert([
            [
                'nama_poli' => 'Spesialis Orthopedi & Traumatologi',
                'kode_poli' => 'OT',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Penyakit Dalam',
                'kode_poli' => 'PD',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Jantung',
                'kode_poli' => 'JP',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Kedokteran Olahraga',
                'kode_poli' => 'KO',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Bedah Umum',
                'kode_poli' => 'B',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Anak',
                'kode_poli' => 'A',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Penyakit Kulit & Kelamin',
                'kode_poli' => 'DV',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Kedokteran Jiwa',
                'kode_poli' => 'KJ',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Paru',
                'kode_poli' => 'P',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Saraf',
                'kode_poli' => 'N',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Urologi',
                'kode_poli' => 'U',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Spesialis Akupuntur Medik',
                'kode_poli' => 'Ak',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Dokter Umum',
                'kode_poli' => '-',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_poli' => 'Dokter Gigi',
                'kode_poli' => 'drg',
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
