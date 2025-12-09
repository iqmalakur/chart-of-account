<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterCoaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('master_coas')->insert([
            [
                "code" => "401",
                "name" => "Gaji Karyawan",
                "category_id" => 1,
            ],
            [
                "code" => "402",
                "name" => "Gaji Ketua MPR",
                "category_id" => 1,
            ],
            [
                "code" => "403",
                "name" => "Profit Trading",
                "category_id" => 2,
            ],
            [
                "code" => "601",
                "name" => "Biaya Sekolah",
                "category_id" => 3,
            ],
            [
                "code" => "602",
                "name" => "Bensin",
                "category_id" => 4,
            ],
            [
                "code" => "603",
                "name" => "Parkir",
                "category_id" => 4,
            ],
            [
                "code" => "604",
                "name" => "Makan Siang",
                "category_id" => 5,
            ],
            [
                "code" => "605",
                "name" => "Makanan Pokok Bulanan",
                "category_id" => 5,
            ],
        ]);
    }
}
