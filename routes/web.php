<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*Route::get('/Producto', function () {
    return "Hola Mundo";
});*/


Route::get('/Producto', [App\Http\Controllers\ProductoController::class, 'index'])
    ->name('producto.index');

Route::get('/Producto/mostrar', [App\Http\Controllers\ProductoController::class, 'mostrar'])
    ->name('producto.mostrar');

Route::get('/Producto/crear', [App\Http\Controllers\ProductoController::class, 'crear'])
    ->name('producto.crear');

Route::post('/Producto/dataformulario', [App\Http\Controllers\ProductoController::class, 'dataformulario'])
    ->name('producto.formdata');

    Route::get('/app', function () {
        return view ('app', ['nombre' =>'Juan Carlos']);
    });

     Route::get('/home', function () {
        return view ('home');
    });

    Route::get('/about', function () {
        return view ('about');
    });

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
