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

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Lost & Found Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [LostItemController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Lost & Found CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/lost-items', [LostItemController::class, 'store'])
        ->name('lost-items.store');

    Route::put('/lost-items/{lostItem}', [LostItemController::class, 'update'])
        ->name('lost-items.update');

    Route::delete('/lost-items/{lostItem}', [LostItemController::class, 'destroy'])
        ->name('lost-items.destroy');

    /*
    |--------------------------------------------------------------------------
    | Lost & Found – Trash Management (PHASE 2)
    |--------------------------------------------------------------------------
    */
    Route::get('/lost-items/trash', [LostItemController::class, 'trash'])
        ->name('lostfound.trash');

    Route::post('/lost-items/{id}/restore', [LostItemController::class, 'restore'])
        ->name('lostfound.restore');

    Route::delete('/lost-items/{id}/force-delete', [LostItemController::class, 'forceDelete'])
        ->name('lostfound.force-delete');

    /*
    |--------------------------------------------------------------------------
    | Lost & Found – Export PDF
    |--------------------------------------------------------------------------
    */
    Route::get('/lost-items/export', [LostItemController::class, 'export'])
        ->name('lostfound.export');

    /*
    |--------------------------------------------------------------------------
    | Item Categories
    |--------------------------------------------------------------------------
    */
    Route::get('/categories', [ItemCategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [ItemCategoryController::class, 'store'])
        ->name('categories.store');

    Route::put('/categories/{category}', [ItemCategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [ItemCategoryController::class, 'destroy'])
        ->name('categories.destroy');

    /*
    |--------------------------------------------------------------------------
    | Optional: Student Dashboard (kept separate)
    |--------------------------------------------------------------------------
    */
    Route::get('/students-dashboard', [StudentController::class, 'index'])
        ->name('students.dashboard');

    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    /*
    |--------------------------------------------------------------------------
    | Settings (Livewire)
    |--------------------------------------------------------------------------
    */
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)
        ->name('settings.profile');

    Route::get('settings/password', Password::class)
        ->name('settings.password');

    Route::get('settings/appearance', Appearance::class)
        ->name('settings.appearance');
});

require __DIR__ . '/auth.php';