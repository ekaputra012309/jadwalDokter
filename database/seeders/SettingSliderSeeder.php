<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('setting_sliders')->insert([
            [
                'user_id' => 1,
                'jadwal_time' => 20,
                'other_time' => 10,
                'group_per_dokter' => 3,
                'group_per_promo' => 2,
                'group_per_info' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
