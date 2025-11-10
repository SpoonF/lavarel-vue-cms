<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\Tag;
use App\Models\User;
use App\Policies\Admin\CategoryPolicy;
use App\Policies\Admin\ProductPolicy;
use App\Policies\Admin\RolePolicy;
use App\Policies\Admin\TagPolicy;
use App\Policies\Admin\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Tag::class, TagPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
    }
}
