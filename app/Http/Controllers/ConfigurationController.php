<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConfigurationController extends Controller
{
    use \App\Traits\LogsActivity;

    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $users = \App\Models\User::with('role')->orderBy('name')->get();
        $roles = \App\Models\Role::with('permissions')->get();
        $permissions = \App\Models\Permission::all();
        $logs = \App\Models\AuditLog::with('user')->orderBy('created_at', 'desc')->take(100)->get();
        
        return view('config.index', compact('categories', 'users', 'roles', 'permissions', 'logs'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        $roleName = \App\Models\Role::find($request->role_id)->name;
        $this->logActivity('Creación de Usuario', "Se creó el usuario: {$user->email} con rol: {$roleName}");

        return redirect()->route('config.index')->with('success', 'Usuario creado correctamente.');
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'permissions' => 'required|array',
        ]);

        $role = \App\Models\Role::create(['name' => $request->name]);
        $role->permissions()->sync($request->permissions);

        $this->logActivity('Creación de Rol', "Se creó el rol: {$role->name} con " . count($request->permissions) . " permisos.");

        return redirect()->route('config.index')->with('success', 'Rol creado correctamente.');
    }

    public function deleteUser(\App\Models\User $user)
    {
        if (\Illuminate\Support\Facades\Auth::id() === $user->id) {
            return back()->with('error', 'No puedes eliminarte a ti mismo.');
        }

        $userEmail = $user->email;
        $user->delete();

        $this->logActivity('Eliminación de Usuario', "Se eliminó el usuario: {$userEmail}");

        return redirect()->route('config.index')->with('success', 'Usuario eliminado.');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        $this->logActivity('Creación de Área', "Se creó el área: {$request->name}");

        return redirect()->route('config.index')->with('success', 'Área agregada correctamente.');
    }

    public function deleteCategory(Category $category)
    {
        $categoryName = $category->name;
        $category->delete();

        $this->logActivity('Eliminación de Área', "Se eliminó el área: {$categoryName}");

        return redirect()->route('config.index')->with('success', 'Área eliminada.');
    }

    public function backupDatabase()
    {
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');
        $dbPort = config('database.connections.mysql.port');

        $fileName = "backup_" . date('Y-m-d_H-i-s') . ".sql";
        $filePath = storage_path("app/" . $fileName);

        // Command for mysqldump
        $command = "mysqldump --user={$dbUser} --password={$dbPass} --host={$dbHost} --port={$dbPort} {$dbName} > " . escapeshellarg($filePath);

        try {
            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                return back()->with('error', 'Error al generar el respaldo. Verifique que mysqldump esté instalado.');
            }

            $this->logActivity('Respaldo de Sistema', "Se generó un respaldo de la base de datos.");

            return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return back()->with('error', 'Error en el sistema: ' . $e->getMessage());
        }
    }
}
