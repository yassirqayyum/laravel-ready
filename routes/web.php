<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ ProfileController::class, 'edit' ])->name('profile.edit');
    Route::patch('/profile', [ ProfileController::class, 'update' ])->name('profile.update');
    Route::delete('/profile', [ ProfileController::class, 'destroy' ])->name('profile.destroy');
});


Route::middleware('guest')
     ->group(function () {

         Route::get('/logout', function () {
             abort(404);
         });

         Route::get('/public', function () {
             abort(404);
         });

         Route::get('/{any}', function () {
             abort(404);
         })->where('any', '.*\.dot');
     });



require __DIR__ . '/auth.php';
