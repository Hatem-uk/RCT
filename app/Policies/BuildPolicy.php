<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Build;
use Illuminate\Auth\Access\HandlesAuthorization;

class BuildPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the build can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the build can view the model.
     */
    public function view(User $user, Build $model): bool
    {
        return true;
    }

    /**
     * Determine whether the build can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the build can update the model.
     */
    public function update(User $user, Build $model): bool
    {
        return true;
    }

    /**
     * Determine whether the build can delete the model.
     */
    public function delete(User $user, Build $model): bool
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
     * Determine whether the build can restore the model.
     */
    public function restore(User $user, Build $model): bool
    {
        return true;
    }

    /**
     * Determine whether the build can permanently delete the model.
     */
    public function forceDelete(User $user, Build $model): bool
    {
        return true;
    }
}
