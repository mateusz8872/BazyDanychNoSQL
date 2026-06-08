<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProduktController;

Route::get('/', fn() => redirect()->route('produkty.index'));
Route::resource('produkty', ProduktController::class)
    ->parameters(['produkty' => 'produkt'])
    ->except(['show']);
