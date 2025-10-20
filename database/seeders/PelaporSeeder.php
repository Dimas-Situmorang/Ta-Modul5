<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PelaporSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $data = [];

        for ($i = 0; $i < 20; $i++) {
            $data[] = [
                'nama_pelapor' => $faker->name,
                'isi_laporan' => $faker->sentence(6, true),
                'tanggal_laporan' => $faker->date('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('pelapor')->insert($data);
    }
}
