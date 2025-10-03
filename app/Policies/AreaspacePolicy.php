<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Areaspace;
use Illuminate\Auth\Access\HandlesAuthorization;

class AreaspacePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the areaspace can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the areaspace can view the model.
     */
    public function view(User $user, Areaspace $model): bool
    {
        return true;
    }

    /**
     * Determine whether the areaspace can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the areaspace can update the model.
     */
    public function update(User $user, Areaspace $model): bool
    {
        return true;
    }

    /**
     * Determine whether the areaspace can delete the model.
     */
    public function delete(User $user, Areaspace $model): bool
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
     * Determine whether the areaspace can restore the model.
     */
    public function restore(User $user, Areaspace $model): bool
    {
        return true;
    }

    /**
     * Determine whether the areaspace can permanently delete the model.
     */
    public function forceDelete(User $user, Areaspace $model): bool
    {
        return true;
    }
}
