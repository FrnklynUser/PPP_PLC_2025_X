<?php

namespace App\Policies;

use App\Models\Ajuste;
use App\Models\System\User;
use Illuminate\Auth\Access\Response;

class AjustePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['supervisor', 'administrador']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ajuste $ajuste): bool
    {
        return $user->hasRole(['supervisor', 'administrador']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['operario', 'supervisor', 'administrador']);
    }

    /**
     * Determine whether the user can approve the model.
     */
    public function approve(User $user, Ajuste $ajuste): bool
    {
        return $user->hasRole(['supervisor', 'administrador']) && $ajuste->estado === 'pendiente';
    }

    /**
     * Determine whether the user can reject the model.
     */
    public function reject(User $user, Ajuste $ajuste): bool
    {
        return $user->hasRole(['supervisor', 'administrador']) && $ajuste->estado === 'pendiente';
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ajuste $ajuste): bool
    {
        return false; // Nadie puede actualizar un ajuste directamente, solo aprobar/rechazar
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ajuste $ajuste): bool
    {
        return false; // No se permite borrar ajustes para mantener el historial
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ajuste $ajuste): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ajuste $ajuste): bool
    {
        return false;
    }
}
