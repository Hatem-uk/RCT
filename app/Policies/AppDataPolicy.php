<?php

namespace App\Policies;

use App\Models\User;
use App\Models\AppData;
use Illuminate\Auth\Access\HandlesAuthorization;

class AppDataPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the appData can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the appData can view the model.
     */
    public function view(User $user, AppData $model): bool
    {
        return true;
    }

    /**
     * Determine whether the appData can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the appData can update the model.
     */
    public function update(User $user, AppData $model): bool
    {
        return true;
    }

    /**
     * Determine whether the appData can delete the model.
     */
    public function delete(User $user, AppData $model): bool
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
     * Determine whether the appData can restore the model.
     */
    public function restore(User $user, AppData $model): bool
    {
        return true;
    }

    /**
     * Determine whether the appData can permanently delete the model.
     */
    public function forceDelete(User $user, AppData $model): bool
    {
        return true;
    }
}
