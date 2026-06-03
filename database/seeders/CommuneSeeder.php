<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commune;
use App\Models\Municipality;

class CommuneSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = database_path('data/communes.csv');

        if (!file_exists($csvFile)) {
            $this->command->error('communes.csv not found');
            return;
        }

        $data = array_map('str_getcsv', file($csvFile));

        // remove header
        array_shift($data);

        $created = 0;
        $skipped = 0;

        foreach ($data as $row) {

            // valida estrutura mínima
            if (count($row) < 5) {
                $skipped++;
                continue;
            }

            $code = trim($row[2]);
            $name = trim($row[1]);
            $old = trim($row[3] ?? null);
            $municipalityId = trim($row[4]);

            // evita dados vazios
            if (!$code || !$name || !$municipalityId) {
                $skipped++;
                continue;
            }

            // valida FK (MUITO importante)
            $municipalityExists = Municipality::where('id', $municipalityId)->exists();

            if (!$municipalityExists) {
                $this->command->warn("Municipality not found for commune: {$code}");
                $skipped++;
                continue;
            }

            Commune::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'old' => $old,
                    'municipality_id' => $municipalityId,
                ]
            );

            $created++;
        }

        $this->command->info("Communes imported successfully 🚀");
        $this->command->info("Created: {$created} | Skipped: {$skipped}");
    }
}
