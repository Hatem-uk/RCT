<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Sketch;
use Illuminate\Auth\Access\HandlesAuthorization;

class SketchPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the sketch can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the sketch can view the model.
     */
    public function view(User $user, Sketch $model): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the sketch can create models.
     */
    public function create(User $user): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the sketch can update the model.
     */
    public function update(User $user, Sketch $model): bool
    {
        return true; // Allow access to delete multiple orders
    }

    /**
     * Determine whether the sketch can delete the model.
     */
    public function delete(User $user, Sketch $model): bool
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
     * Determine whether the sketch can restore the model.
     */
    public function restore(User $user, Sketch $model): bool
    {
        return false;
    }

    /**
     * Determine whether the sketch can permanently delete the model.
     */
    public function forceDelete(User $user, Sketch $model): bool
    {
        return false;
    }
}
