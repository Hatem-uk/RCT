<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Preferable;
use Illuminate\Auth\Access\HandlesAuthorization;

class PreferablePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the preferable can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Allow access to delete an order
    }

    /**
     * Determine whether the preferable can view the model.
     */
    public function view(User $user, Preferable $model): bool
    {
        return true; // Allow access to delete an order
    }

    /**
     * Determine whether the preferable can create models.
     */
    public function create(User $user): bool
    {
        return true; // Allow access to delete an order
    }

    /**
     * Determine whether the preferable can update the model.
     */
    public function update(User $user, Preferable $model): bool
    {
        return true; // Allow access to delete an order
    }

    /**
     * Determine whether the preferable can delete the model.
     */
    public function delete(User $user, Preferable $model): bool
    {
        return true; // Allow access to delete an order
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return true; // Allow access to delete an order
    }

    /**
     * Determine whether the preferable can restore the model.
     */
    public function restore(User $user, Preferable $model): bool
    {
        return false;
    }

    /**
     * Determine whether the preferable can permanently delete the model.
     */
    public function forceDelete(User $user, Preferable $model): bool
    {
        return false;
    }
}
