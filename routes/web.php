<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Client
use App\Http\Controllers\Client\CatalogController as ClientCatalog;
use App\Http\Controllers\Client\ProductController as ClientProduct;

Route::get('/catalog', [ClientCatalog::class, 'index'])->name('catalog');
Route::get('/product', [ClientProduct::class, 'index'])->name('product');

Route::middleware(App\Http\Middleware\AdminPanelMiddleware::class)
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\HomeController::class, 'index'])->name('home');

        Route::controller(App\Http\Controllers\Admin\ProductController::class)
            ->prefix('product')
            ->name('product.')
            ->group(function () {
                Route::get('/list', 'index')->name('list')->can('viewAny', 'product');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{product}/edit',  'edit')->name('edit');
                Route::patch('/{product}', 'update')->name('update');
                Route::delete('/{product}', 'destroy')->name('destroy');
            });
        Route::controller(App\Http\Controllers\Admin\CategoryController::class)
            ->prefix('category')
            ->name('category.')
            ->group(function () {
                Route::get('/list', 'index')->name('list');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{category}/edit', 'edit')->name('edit');
                Route::patch('/{category}', 'update')->name('update');
                Route::delete('/{category}', 'destroy')->name('destroy');
            });
        Route::controller(App\Http\Controllers\Admin\TagController::class)
            ->prefix('tag')
            ->name('tag.')
            ->group(function () {
                Route::get('/list', 'index')->name('list');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{tag}/edit', 'edit')->name('edit');
                Route::patch('/{tag}', 'update')->name('update');
                Route::delete('/{tag}', 'destroy')->name('destroy');
            });
        Route::controller(App\Http\Controllers\Admin\UserController::class)
            ->prefix('user')
            ->name('user.')
            ->group(function () {
                Route::get('/list', 'index')->name('list');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{user}/edit', 'edit')->name('edit');
                Route::patch('/{user}', 'update')->name('update');
                Route::delete('/{user}', 'destroy')->name('destroy');
            });
        Route::controller(App\Http\Controllers\Admin\RoleController::class)
            ->prefix('role')
            ->name('role.')
            ->group(function () {
                Route::get('/list', 'index')->name('list');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{role}/edit', 'edit')->name('edit');
                Route::patch('/{role}', 'update')->name('update');
                Route::delete('/{role}', 'destroy')->name('destroy');
            });
    });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
