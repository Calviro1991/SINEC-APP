<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/permissions.csv');

        if (! file_exists($path)) {
            $this->command->error("Ficheiro não encontrado: {$path}");
            return;
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle); // ignorar cabeçalho

        while (($row = fgetcsv($handle)) !== false) {
            [$name, $description] = $row;

            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['description' => $description, 'guard_name' => 'web']
            );
        }

        fclose($handle);
    }
}
