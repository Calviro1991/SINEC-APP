
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| USER ROLES — Gestão de atribuição de roles
|--------------------------------------------------------------------------
*/

Route::prefix('settings/user-roles')
    ->name('settings.user-roles.')
    ->middleware([''])
    ->group(function () {

        Route::get('/',          [UserRoleController::class, 'index'])->name('index');
        Route::get('/create',    [UserRoleController::class, 'create'])->name('create');
        Route::get('/{id}',      [UserRoleController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [UserRoleController::class, 'edit'])->name('edit');
        Route::put('/{id}',      [UserRoleController::class, 'update'])->name('update');
        Route::delete('/{id}',   [UserRoleController::class, 'destroy'])->name('destroy');

        /*
        |----------------------------------------------------------------------
        | USERS — aninhado em settings/user-roles/users
        |----------------------------------------------------------------------
        */
        Route::prefix('users')
            ->name('users.')
            ->group(function () {

                Route::get('/',          [UserController::class, 'index'])->name('index');
                Route::get('/create',    [UserController::class, 'create'])->name('create');
                Route::post('/',         [UserController::class, 'store'])->name('store');
                Route::get('/{id}',      [UserController::class, 'show'])->name('show');
                Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
                Route::put('/{id}',      [UserController::class, 'update'])->name('update');
                Route::delete('/{id}',   [UserController::class, 'destroy'])->name('destroy');
            });
    });
