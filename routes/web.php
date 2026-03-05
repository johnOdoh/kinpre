<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.index');
})->name('home');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::livewire('/staff/create', 'pages::staff.create')->name('create-staff');
    Route::livewire('/staff/edit/{id}', 'pages::staff.create')->name('edit-staff');
    Route::livewire('/staff', 'pages::staff.list')->name('staff-list');
    Route::livewire('/staff/{user}', 'pages::staff.view')->name('staff-view');

    Route::livewire('/report', 'pages::report')->name('report');
});

require __DIR__ . '/settings.php';
