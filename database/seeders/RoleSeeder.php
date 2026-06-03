<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/roles.csv');

        if (! file_exists($path)) {
            $this->command->error("Ficheiro não encontrado: {$path}");
            return;
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle); // ignorar cabeçalho

        while (($row = fgetcsv($handle)) !== false) {
            [$name, $description] = $row;

            Role::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['description' => $description, 'guard_name' => 'web']
            );
        }

        fclose($handle);
    }
}
