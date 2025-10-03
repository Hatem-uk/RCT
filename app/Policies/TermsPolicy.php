<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Terms;
use Illuminate\Auth\Access\HandlesAuthorization;

class TermsPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the terms can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the terms can view the model.
     */
    public function view(User $user, Terms $model): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the terms can create models.
     */
    public function create(User $user): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the terms can update the model.
     */
    public function update(User $user, Terms $model): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the terms can delete the model.
     */
    public function delete(User $user, Terms $model): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the terms can restore the model.
     */
    public function restore(User $user, Terms $model): bool
    {
        return false;
    }

    /**
     * Determine whether the terms can permanently delete the model.
     */
    public function forceDelete(User $user, Terms $model): bool
    {
        return false;
    }
}
