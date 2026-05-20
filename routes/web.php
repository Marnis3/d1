<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ItemCatalog; 


Route::view('/', 'welcome')->name('home');
Route::view("new",'newserv');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('catalog', ItemCatalog::class)->name('catalog');
});

require __DIR__ . '/settings.php';
