<?php

use Illuminate\Support\Facades\Route;
use App\Models\group;
use App\Http\Controllers\GroupController;
use App\Models\todo;
use App\Http\Controllers\todoController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');   // HARUS SAMA: nama route 'dashboard' (dipakai sidebar dan form filter)

    // grup
    Route::get('groups', [GroupController::class, 'index'])->name('groups');   // HARUS SAMA: nama route 'groups' (dipakai di redirect store dan form filter)
    Route::post('groups', [GroupController::class, 'store'])->name('groups.store');   // tetap
    Route::get('groups/{group}', [GroupController::class, 'show'])->name('groups.show');          // HARUS SAMA: nama route dipakai di tombol Aksi
    Route::get('groups/{group}/edit', [GroupController::class, 'edit'])->name('groups.edit');
    Route::put('groups/{group}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');


    // todo

    Route::get('todo', [todoController::class, 'index'])->name('todo');
    Route::get('todo/create', [todoController::class, 'create'])->name('todo.create');
    Route::post('todo', [todoController::class, 'store'])->name('todo.store');
    Route::delete('todo/{todo}', [todoController::class, 'destroy'])->name('todo.destroy');
    Route::get('todo/{todo}/edit', [todoController::class, 'edit'])->name('todo.edit');   // nama route: todo.edit
    Route::put('todo/{todo}', [todoController::class, 'update'])->name('todo.update');    // nama route: todo.update
});

require __DIR__ . '/settings.php';
