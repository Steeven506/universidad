<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class UpdateUserRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:role {email : Email del usuario} {role : Nombre del rol (admin o estudiante)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualizar el rol de un usuario';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $roleName = strtolower($this->argument('role'));
        
        // Validar que el rol sea válido
        if (!in_array($roleName, ['admin', 'estudiante'])) {
            $this->error('El rol debe ser "admin" o "estudiante"');
            return 1;
        }
        
        // Buscar el usuario
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error('Usuario no encontrado');
            return 1;
        }
        
        // Buscar el rol
        $role = Role::where('name', $roleName)->first();
        
        if (!$role) {
            $this->error('Rol no encontrado');
            return 1;
        }
        
        // Actualizar el rol
        $user->role_id = $role->id;
        $user->save();
        
        $this->info("Se ha actualizado el rol de {$user->email} a {$roleName}");
        return 0;
    }
}
