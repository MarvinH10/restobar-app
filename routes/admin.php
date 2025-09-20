<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Settings Company and Branch
    Route::get('settings/company', [CompanyController::class, 'index'])->name('company.index');
    Route::post('settings/company', [CompanyController::class, 'store'])->name('company.store');
    Route::get('settings/company/{id}', [CompanyController::class, 'show'])->name('company.show');
    Route::get('settings/company/{id}/edit', [CompanyController::class, 'edit'])->name('company.edit');
    Route::put('settings/company/{id}', [CompanyController::class, 'update'])->name('company.update');

    Route::get('settings/branch', [BranchController::class, 'index'])->name('branch.index');

    // Roles management
    Route::get('roles', [RolController::class, 'index'])->name('roles.index');

    // Users management
    Route::get('users', [UserController::class, 'index'])->name('users.index');
});
