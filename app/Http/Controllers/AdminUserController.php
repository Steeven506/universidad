<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $usuarios = User::with('role')->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
        ]);

        // No permitir cambio de datos de administradores
        if ($user->isAdmin()) {
            return back()->with('error', 'No se puede modificar un usuario administrador.');
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ]);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Change user role with special password verification.
     */
    public function changeRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'admin_password' => 'required|string',
        ]);

        // Verificar contraseña especial
        if ($request->admin_password !== '1234') {
            return back()->with('error', 'Contraseña de administrador incorrecta.');
        }

        // No permitir cambio de rol a administradores
        if ($user->isAdmin()) {
            return back()->with('error', 'No se puede cambiar el rol de un usuario administrador.');
        }

        $oldRole = $user->role->name;
        $newRole = Role::find($request->role_id);

        $user->update(['role_id' => $request->role_id]);

        return back()->with('success', "Rol cambiado de '{$oldRole}' a '{$newRole->name}' correctamente.");
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // No permitir eliminar administradores
        if ($user->isAdmin()) {
            return back()->with('error', 'No se puede eliminar un usuario administrador.');
        }

        // No permitir que el usuario se elimine a sí mismo
        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'No puedes eliminarte a ti mismo.');
        }

        $user->delete();

        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}
