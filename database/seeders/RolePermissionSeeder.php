<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/role_permissions.csv');

        if (!file_exists($path)) {
            $this->command->error("Ficheiro não encontrado: {$path}");
            return;
        }

        $map = [];

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {

            if (count($row) < 2) {
                continue;
            }

            $permission = trim($row[0]);
            $role = trim($row[1]);

            if (!$permission || !$role) {
                continue;
            }

            $map[$role][] = $permission;
        }

        fclose($handle);

        foreach ($map as $roleName => $permissions) {

            $role = Role::findByName($roleName, 'web');

            if (! $role) {
                $this->command->error("Role não encontrada: {$roleName}");
                continue;
            }

            $permissionObjects = Permission::whereIn('name', $permissions)
                ->where('guard_name', 'web')
                ->get();

            if ($permissionObjects->isEmpty()) {
                $this->command->warn("Nenhuma permission encontrada para: {$roleName}");
                continue;
            }

            $role->syncPermissions($permissionObjects);
        }
    }
}
