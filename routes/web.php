
<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::auth();

// New Password Setup Routes
Route::get('/new-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'showNewPasswordForm'])
    ->name('password.new')
    ->middleware('auth');

Route::post('/new-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'setNewPassword'])
    ->name('password.set')
    ->middleware('auth');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// User Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/overview', [App\Http\Controllers\DashboardController::class, 'overview'])->name('dashboard.overview');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::get('/user/dashboard', [App\Http\Controllers\UserController::class, 'index'])->name('user.dashboard');
    Route::put('/user/profile', [App\Http\Controllers\UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::put('/user/password', [App\Http\Controllers\UserController::class, 'updatePassword'])->name('user.password.update');

    // Name Routes
    Route::resource('name', App\Http\Controllers\NameController::class);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('home');
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/overview', [App\Http\Controllers\Admin\DashboardController::class, 'overview'])->name('dashboard.overview');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'destroy'])->name('profile.delete');
    
    // User management routes
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('show')->where('id', '[0-9]+');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit')->where('id', '[0-9]+');
        Route::put('/{id}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('update')->where('id', '[0-9]+');
        Route::delete('/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy')->where('id', '[0-9]+');
        Route::post('/{id}/restore', [App\Http\Controllers\Admin\UserController::class, 'restore'])->name('restore')->where('id', '[0-9]+');
    });
});
Route::post('/users/{id}/restore', [App\Http\Controllers\Admin\UserController::class, 'restore'])->name('users.restore');
