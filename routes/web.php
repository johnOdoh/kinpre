<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.index');
})->name('home');

Route::get('/service/ngo', function () {
    return view('public.services.ngo');
})->name('service.ngo');

Route::get('/service/business-franchise', function () {
    return view('public.services.business-franchise');
})->name('service.business-franchise');

Route::get('/service/real-estate', function () {
    return view('public.services.real-estate');
})->name('service.real-estate');

Route::get('/service/financial-services', function () {
    return view('public.services.financial-services');
})->name('service.financial-services');

Route::get('/portfolio-details', function () {
    return view('public.portfolio-details');
})->name('portfolio-details');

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
