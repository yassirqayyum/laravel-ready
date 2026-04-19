<?php


use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('applicants.dashboard');
})->name('dashboard');


Route::prefix('applications')->name('applications.')->group(function () {


    Route::get('/new', function () {
        return view('applicants.test-applicant');
    })->name('new');

    Route::get('/applied', function () {
        return view('applicants.test-applicant');
    })->name('applied');

});
