<?php

use App\Http\Controllers\Web\ComparisonController;
use App\Http\Controllers\Web\LeadController;
use App\Http\Controllers\Web\MortgageController;
use App\Http\Controllers\Web\PropertyController;
use App\Http\Controllers\Web\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PropertyController::class, 'list'])->name('home');

Route::get('login', [UsersController::class, 'list'])->name('auth.login');
Route::get('register', [UsersController::class, 'edit'])->name('auth.register');
Route::get('password/change', [UsersController::class, 'edit'])->name('auth.password');
Route::post('auth', [UsersController::class, 'save'])->name('auth.save');
Route::post('logout', [UsersController::class, 'delete'])->name('auth.logout');

Route::get('properties/manage/{property?}', [PropertyController::class, 'edit'])->name('properties.edit');
Route::get('properties/{property?}', [PropertyController::class, 'list'])->name('properties.list');
Route::post('properties/{property?}', [PropertyController::class, 'save'])->name('properties.save');
Route::delete('properties/{property}', [PropertyController::class, 'delete'])->name('properties.delete');

Route::post('properties/{property}/leads', [LeadController::class, 'save'])->name('leads.save');

Route::middleware(['auth:web', 'permission:manage leads'])->group(function (): void {
    Route::get('leads/{lead?}', [LeadController::class, 'list'])->name('leads.list');
    Route::get('leads/{lead}/edit', [LeadController::class, 'edit'])->name('leads.edit');
    Route::post('leads/{lead?}', [LeadController::class, 'save'])->name('leads.update');
    Route::delete('leads/{lead}', [LeadController::class, 'delete'])->name('leads.delete');
});

Route::post('compare', [ComparisonController::class, 'save'])->name('comparison.save');
Route::get('compare/{ids?}', [ComparisonController::class, 'list'])->name('comparison.list');
Route::post('compare/add/{property}', [ComparisonController::class, 'edit'])->name('comparison.edit');
Route::delete('compare/remove/{property}', [ComparisonController::class, 'delete'])->name('comparison.delete');
Route::delete('compare', [ComparisonController::class, 'delete'])->name('comparison.clear');

Route::get('mortgage/{property?}', [MortgageController::class, 'list'])->name('mortgage.list');
Route::post('mortgage/{property?}', [MortgageController::class, 'save'])->name('mortgage.save');
Route::delete('mortgage', [MortgageController::class, 'delete'])->name('mortgage.delete');
