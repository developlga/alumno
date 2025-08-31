<?php

use App\Livewire\Alumnos\Index as AlumnosIndex;
use App\Livewire\Docentes\Index as DocentesIndex;
use App\Livewire\Profile as ProfileIndex;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('alumnos', AlumnosIndex::class)->name('alumnos.index');
    Route::get('docentes', DocentesIndex::class)->name('docentes.index');
    
});



Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});


require __DIR__.'/auth.php';
