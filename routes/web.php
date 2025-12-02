<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LostItemController;
use App\Http\Controllers\ItemCategoryController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// OLD /dashboard routes REMOVED:
// Route::get('/dashboard', function () { return redirect()->route('dashboard'); });
// Route::get('/dashboard', [StudentController::class, 'index'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // 👉 Lost & Found dashboard now uses /dashboard
    Route::get('/dashboard', [LostItemController::class, 'index'])->name('dashboard');

    // (Optional) keep the old student dashboard on a different URL
    Route::get('/students-dashboard', [StudentController::class, 'index'])->name('students.dashboard');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');

    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::post('/lost-items', [LostItemController::class, 'store'])->name('lost-items.store');
    Route::put('/lost-items/{lostItem}', [LostItemController::class, 'update'])->name('lost-items.update');
    Route::delete('/lost-items/{lostItem}', [LostItemController::class, 'destroy'])->name('lost-items.destroy');

    Route::get('/categories', [ItemCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [ItemCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [ItemCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [ItemCategoryController::class, 'destroy'])->name('categories.destroy');
});

require __DIR__.'/auth.php';