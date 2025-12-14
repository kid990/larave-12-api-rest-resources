<?php

namespace App\Policies;

use App\Models\Estudiante;
use App\Models\User;

class EstudiantePolicy
{
    /**
     * Perform pre-authorization checks.
     * Admins tienen acceso completo a todas las acciones.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Solo admin puede ver todos los estudiantes (verificado en before)
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Estudiante $estudiante): bool
    {
        // Estudiante solo puede ver su propio perfil
        return $user->id === $estudiante->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Solo admin puede crear estudiantes (verificado en before)
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Estudiante $estudiante): bool
    {
        // Estudiante solo puede actualizar su propio perfil
        return $user->id === $estudiante->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Estudiante $estudiante): bool
    {
        // Solo admin puede eliminar estudiantes (verificado en before)
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Estudiante $estudiante): bool
    {
        // Solo admin puede restaurar estudiantes (verificado en before)
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Estudiante $estudiante): bool
    {
        // Solo admin puede eliminar permanentemente estudiantes (verificado en before)
        return false;
    }
}
