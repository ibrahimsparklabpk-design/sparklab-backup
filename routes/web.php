<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home route (agar chahiye ho to uncomment karen)
// Route::get('/', function () {
//     return view('welcome');
// });



// ================= Default Breeze Auth Routes =================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze auth routes
require __DIR__.'/auth.php';



// ================= Admin Routes =================
Route::prefix('admin')->middleware('auth')->group(function() {

    // Dashboard
    Route::resource('dashboard', App\Http\Controllers\Admin\DashboardController::class);

    // user section
    Route::resource('user' , App\Http\Controllers\Admin\UserController::class);

    // Blog section
    Route::resource('blog', App\Http\Controllers\Admin\BlogController::class);
    Route::get('blog/toggle/{id}', [App\Http\Controllers\Admin\BlogStatusController::class, 'status'])->name('blog.status');

    // Event section
    Route::resource('event', App\Http\Controllers\Admin\EventController::class);
    Route::get('event/toggle/{id}', [App\Http\Controllers\Admin\EventStatusController::class, 'status'])->name('event.status');

    //Role section
    Route::resource('role' , App\Http\Controllers\Admin\RoleController::class);

    //contact section
    Route::get('contact' , [App\Http\Controllers\Admin\ContactController::class , 'index'])->name('contact.index');

});

