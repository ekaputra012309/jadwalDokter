<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dokters')->insert([
            ['nama_dokter' => 'dr. Aldico Juniarto Sapardan,Sp.OT', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Gazali Said,Sp.OT (K),MARS', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Harry Supratama Aziz, Sp.OT.,FICS', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Isa An Nagib, Sp. OT ( K), FICS', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Ismail Salim,Sp.OT', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Joko Santoso,Sp.OT,FICS,COMSK,AIF', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Mohamad Yogialamsa,MS,Sp.OT, (K)', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Putu Mira Indrayanti,Sp.OT (K)', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Reza Rahmat, Sp.OT', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Sofyanuddin, Sp. OT, FICS', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Zen Firhan,Sp.OT.M.Biomed', 'poli_id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Muhammad Syafiq, Sp. PD.K.GH', 'poli_id' => 2, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Yomi Islamiyati, Sp.PD', 'poli_id' => 2, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Adnil Basha, Sp. JP(K)', 'poli_id' => 3, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Ronally Rasmin, Sp. JP,FIHA', 'poli_id' => 3, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. I Nyoman Winata,Sp.KO', 'poli_id' => 4, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Kurza Mulyani,Sp.KO', 'poli_id' => 4, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Bayu Hendratmoko.Sp.B', 'poli_id' => 5, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Krisbanu,Sp.B', 'poli_id' => 5, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Slamet Iman Sampurno, Sp.A', 'poli_id' => 6, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Felly Nazlia,Sp.DV', 'poli_id' => 7, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Syailendra W. S., Sp.KJ', 'poli_id' => 8, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Rita Rogayah,S.P (K)', 'poli_id' => 9, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Fadia Hasna Thohari, Sp.N', 'poli_id' => 10, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Susi Harini, Sp. N', 'poli_id' => 10, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Samycha Jusuf, Sp. U', 'poli_id' => 11, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Sri Wahdini,Sp. Ak', 'poli_id' => 12, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'M. RINA UJIANTI, dr.', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'MUHAMAD BAIHAQI RACHMAN, dr', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'Rocky Rizkiansyah Putra, dr', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Ahmad Syarif Shahab', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Fathimah Ayu Rahimah', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Jihan Nabila Regar', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'dr. Maulana Alfansury', 'poli_id' => 13, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'drg. Eka Putri Oktarina', 'poli_id' => 14, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'drg. Novia Zain Masyhur', 'poli_id' => 14, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'drg. Retno Agustini', 'poli_id' => 14, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_dokter' => 'drg. Titi Savitri', 'poli_id' => 14, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
