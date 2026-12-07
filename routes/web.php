<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Route::inertia('companies', 'Companies');
    // Route::inertia('companies', 'Companies')->name('companies.list');
    Route::redirect('companies', '/companies/list')->name('companies');
    Route::inertia('companies/list', 'companies/list')->name('companies.list');

});

require __DIR__.'/settings.php';
