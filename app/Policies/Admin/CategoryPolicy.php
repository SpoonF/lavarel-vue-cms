<?php

namespace App\Policies\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Определите, может ли пользователь просматривать какие-либо модели.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Определите, может ли пользователь просматривать модель.
     */
    public function view(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Определите, может ли пользователь создавать модели.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Определите, может ли пользователь обновить модель.
     */
    public function update(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Определите, может ли пользователь удалить модель.
     */
    public function delete(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Определите, может ли пользователь восстановить модель.
     */
    public function restore(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Определите, может ли пользователь навсегда удалить модель.
     */
    public function forceDelete(User $user, Category $category): bool
    {
        return false;
    }
}
