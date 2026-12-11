<?php

use Illuminate\Support\Facades\Route;



Route::view('/', 'landingpage.booth')->name('home');
Route::view('/gallery', 'landingpage.gallery')->name('gallery');
Route::view('/about', 'landingpage.about')->name('about');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::view('/login', 'admin.login')->name('login');
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/frames', 'admin.frames')->name('frames');
    Route::view('/backgrounds', 'admin.backgrounds')->name('backgrounds');
    Route::view('/categories', 'admin.categories')->name('categories');
    Route::view('/gallery', 'admin.gallery')->name('gallery');
    Route::view('/qr', 'admin.qr')->name('qr');
});
