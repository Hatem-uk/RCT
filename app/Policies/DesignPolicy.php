<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Design;
use Illuminate\Auth\Access\HandlesAuthorization;

class DesignPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the design can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the design can view the model.
     */
    public function view(User $user, Design $model): bool
    {
        return true;
    }

    /**
     * Determine whether the design can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the design can update the model.
     */
    public function update(User $user, Design $model): bool
    {
        return true;
    }

    /**
     * Determine whether the design can delete the model.
     */
    public function delete(User $user, Design $model): bool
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
     * Determine whether the design can restore the model.
     */
    public function restore(User $user, Design $model): bool
    {
        return true;
    }

    /**
     * Determine whether the design can permanently delete the model.
     */
    public function forceDelete(User $user, Design $model): bool
    {
        return true;
    }
}
