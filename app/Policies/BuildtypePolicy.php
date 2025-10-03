<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Buildtype;
use Illuminate\Auth\Access\HandlesAuthorization;

class BuildtypePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the buildtype can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the buildtype can view the model.
     */
    public function view(User $user, Buildtype $model): bool
    {
        return true;
    }

    /**
     * Determine whether the buildtype can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the buildtype can update the model.
     */
    public function update(User $user, Buildtype $model): bool
    {
        return true;
    }

    /**
     * Determine whether the buildtype can delete the model.
     */
    public function delete(User $user, Buildtype $model): bool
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
     * Determine whether the buildtype can restore the model.
     */
    public function restore(User $user, Buildtype $model): bool
    {
        return true;
    }

    /**
     * Determine whether the buildtype can permanently delete the model.
     */
    public function forceDelete(User $user, Buildtype $model): bool
    {
        return true;
    }
}
