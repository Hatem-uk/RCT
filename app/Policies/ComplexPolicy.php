<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Complex;
use Illuminate\Auth\Access\HandlesAuthorization;

class ComplexPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the complex can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the complex can view the model.
     */
    public function view(User $user, Complex $model): bool
    {
        return true;
    }

    /**
     * Determine whether the complex can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the complex can update the model.
     */
    public function update(User $user, Complex $model): bool
    {
        return true;
    }

    /**
     * Determine whether the complex can delete the model.
     */
    public function delete(User $user, Complex $model): bool
    {
        return true;
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the complex can restore the model.
     */
    public function restore(User $user, Complex $model): bool
    {
        return true;
    }

    /**
     * Determine whether the complex can permanently delete the model.
     */
    public function forceDelete(User $user, Complex $model): bool
    {
        return true;
    }
}
