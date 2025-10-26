<?php

namespace App\Policies;

use App\Models\Clasificado;
use App\Models\Admin;
use Illuminate\Auth\Access\Response;

class ClasificadoPolicy
{
    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        // Admins ven todos, operadores solo pendientes
        return in_array($admin->role, ['admin', 'operator']);
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin, Clasificado $clasificado): bool
    {
        if ($admin->role === 'admin') {
            return true; // Admin ve todo
        }

        if ($admin->role === 'operator') {
            return $clasificado->state === 'pending'; // Operador solo pendientes
        }

        return false;
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        // Ninguno de los roles crea clasificados desde el panel
        return false;
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin, Clasificado $clasificado): bool
    {
        // Solo admin puede editar cualquier campo
        return $admin->role === 'admin';
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin, Clasificado $clasificado): bool
    {
        return $admin->role === 'admin';
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(Admin $admin, Clasificado $clasificado): bool
    {
        return $admin->role === 'admin';
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(Admin $admin, Clasificado $clasificado): bool
    {
        return $admin->role === 'admin';
    }

    /**
     * Acción personalizada: aprobar/rechazar clasificado
     */
    public function moderate(Admin $admin, Clasificado $clasificado): bool
    {
        return $admin->role === 'operator' && $clasificado->state === 'pending';
    }
}

