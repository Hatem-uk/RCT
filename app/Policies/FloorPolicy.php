<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Floor;
use Illuminate\Auth\Access\HandlesAuthorization;

class FloorPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the floor can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the floor can view the model.
     */
    public function view(User $user, Floor $model): bool
    {
        return true;
    }

    /**
     * Determine whether the floor can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the floor can update the model.
     */
    public function update(User $user, Floor $model): bool
    {
        return true;
    }

    /**
     * Determine whether the floor can delete the model.
     */
    public function delete(User $user, Floor $model): bool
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
     * Determine whether the floor can restore the model.
     */
    public function restore(User $user, Floor $model): bool
    {
        return true;
    }

    /**
     * Determine whether the floor can permanently delete the model.
     */
    public function forceDelete(User $user, Floor $model): bool
    {
        return true;
    }
}
