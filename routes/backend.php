<?php


use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('backend.dashboard');
})->name('dashboard');

Route::prefix('applications')->name('applications.')->group(function () {

    Route::get('/current', function () {
        return view('backend.test-applicant');
    })->name('current');

    Route::get('/previous', function () {
        return view('backend.test-applicant');
    })->name('previous');

});
