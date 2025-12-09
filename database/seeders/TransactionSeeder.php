<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("transactions")->insert([
            [
                "coa_code" => "401",
                "coa_name_snapshot" => "Gaji Karyawan",
                "category_name_snapshot" => "Salary",
                "description" => "Gaji Di Persuhaan A",
                "debit" => 0,
                "credit" => 5000000,
                "created_at" => "2022-01-01",
                "updated_at" => "2022-01-01",
            ],
            [
                "coa_code" => "402",
                "coa_name_snapshot" => "Gaji Ketua MPR",
                "category_name_snapshot" => "Salary",
                "description" => "Gaji Ketum",
                "debit" => 0,
                "credit" => 7000000,
                "created_at" => "2022-02-01",
                "updated_at" => "2022-02-01",
            ],
            [
                "coa_code" => "602",
                "coa_name_snapshot" => "Bensin",
                "category_name_snapshot" => "Transport Expense",
                "description" => "Bensin Anak",
                "debit" => 25000,
                "credit" => 0,
                "created_at" => "2022-10-01",
                "updated_at" => "2022-10-01",
            ],
        ]);
    }
}
