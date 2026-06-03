<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $csvFile = database_path('data/municipalities.csv');

        $data = array_map('str_getcsv', file($csvFile));

        array_shift($data);

        foreach ($data as $row) {

            Municipality::create([
                'name' => $row[1],
                'code' => $row[2],
                'old' => $row[3] ?? null,
                'province_id' => $row[4],
            ]);
        }
    }
}
