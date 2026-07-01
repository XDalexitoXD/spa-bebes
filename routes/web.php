<?php

use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\HijoController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

///Admin Routes
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('clientes', ClienteController::class);
    Route::resource('hijos', HijoController::class);
});
// Para exportación
Route::get('admin/clientes/export/{format}', [ClienteController::class, 'export'])->name('admin.clientes.export');

// Para eliminación masiva
Route::delete('admin/clientes/bulk-delete', [ClienteController::class, 'bulkDelete'])->name('admin.clientes.bulk-delete');

require __DIR__ . '/auth.php';
