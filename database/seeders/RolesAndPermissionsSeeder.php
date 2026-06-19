<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Define Permissions
        $permissions = [
            'view_files' => 'Ver Archivos',
            'upload_files' => 'Subir Archivos',
            'delete_files' => 'Eliminar Archivos',
            'manage_categories' => 'Gestionar Áreas',
            'manage_users' => 'Gestionar Usuarios',
            'manage_config' => 'Administración General',
            'view_logs' => 'Ver Registros de Actividad',
            'backup_db' => 'Realizar Backups'
        ];

        foreach ($permissions as $slug => $name) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        // Define Roles
        $adminRole = Role::updateOrCreate(['name' => 'Administrador']);
        $userRole = Role::updateOrCreate(['name' => 'Usuario']);

        // Assign All Permissions to Admin
        $adminRole->permissions()->sync(Permission::all());

        // Assign Basic Permissions to Usuario
        $userRole->permissions()->sync(
            Permission::whereIn('slug', ['view_files', 'upload_files'])->get()
        );

        // Ensure the default admin exists and has role_id
        $adminUser = User::where('email', 'admin@digitaliz.com')->first();
        if ($adminUser) {
            $adminUser->update(['role_id' => $adminRole->id]);
        }
    }
}
