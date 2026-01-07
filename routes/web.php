<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home/{id?}', function(Request $request, ?string $id = "User") {
    return view('home');
});

Route::get('/profile', function() {
    return view('profile');
})->name('profile');   

// Route::redirect('/welcome', route('profile')); // will not work because Route::redirect only takes static URIs not route() helper stuff;

Route::prefix('profile')->group(function (){
    Route::name('profile.')->group(function (){
        Route::get('/settings', function () {
            return 'Settings';
        })->name('settings');

        Route::get('/details', function () {
            return 'Profile information';
        })->name('details');
    });
});

// Fallback
Route::fallback(function() {
    return view('fallback');    
});

