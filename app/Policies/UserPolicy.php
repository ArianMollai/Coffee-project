<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if($user->level==='creator'){
            return true;
        }

        return $user->HasPermission('view-users');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        if($user->level==='creator'){
            return true;
        }

        if($user->id===$model->id){
            return true;
        }

        if($model->leve==='creator'){
            return false;
        }

        return $user->HasPermission('view-users');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if($user->level==='creator'){
            return true;
        }

        return $user->HasPermission('create-users');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        if($model->level==="creator"){
            return false;
        }

        if($user->id === $model->id){
            return true;
        }

        if($user->level==='creator'){
            return true;
        }

        return $user->HasPermission('update-users');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        if($model->level==="creator"){
            return false;
        }

        if($user->level==='creator'){
            return true;
        }

        return $user->hasPermission('delete-users');
    }

    public function AssignRoles(User $user, User $model): bool
    {
        if($model->level==="creator"){
            return false;
        }

        return $user->level==="creator"; 
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }

    public function updateLevel(User $user, User $model): bool
    {
        if($model->level === "creator"){
            return false;
        }

        return $user->level === "creator";
    }

    public function updatePassword(User $user, User $model): bool
    {
        if($model->level === "creator"){
            return false;
        }

        if($user->level === "creator" || $user->id === $model->id){
            return true;
        }

        return $user->HasPermission('update-users');
    }

    public function adminSession(User $user): bool
    {
        return in_array($user->level, ['admin', 'creator'], true);
    }
}