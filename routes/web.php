<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/', 'public.home')->name('home');
Route::view('/cerita', 'public.story')->name('story');
Route::get('/menu', [MenuController::class, 'publicIndex'])->name('menus.public.index');
Route::get('/menu/{menu}', [MenuController::class, 'publicShow'])->name('menus.public.show');
Route::get('/uploaded/{path}', function (string $path) {
    $disk = Storage::disk('public');

    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*')->name('menu.image');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/menus/export/pdf', [MenuController::class, 'exportPdf'])->name('menus.pdf');
    Route::resource('menus', MenuController::class)->names('menus');
});
