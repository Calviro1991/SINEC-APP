<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = database_path('data/provinces.csv');

        $file = fopen($csvFile, 'r');

        // Ignora cabeçalho
        fgetcsv($file);

        while (($row = fgetcsv($file, 1000, ',')) !== false) {

            Province::create([
                'code_province' => $row[0],
                'province' => $row[1],
                'description' => $row[2] ?? 'Sem descrição',
                'old' => $row[3] ?? null,
            ]);
        }

        fclose($file);
    }
}
