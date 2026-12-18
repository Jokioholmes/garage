<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReparationController;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\VehiculeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::resource('vehicules', VehiculeController::class);
Route::resource('techniciens', TechnicienController::class);
Route::resource('reparations', ReparationController::class);
Route::patch('reparations/{reparation}/terminer', [ReparationController::class, 'complete'])
    ->name('reparations.complete');

Route::get('sitemap.xml', fn () => response()
    ->view('sitemap', ['urls' => [
        ['loc' => route('home'), 'priority' => '1.0'],
        ['loc' => route('vehicules.index'), 'priority' => '0.8'],
        ['loc' => route('reparations.index'), 'priority' => '0.8'],
        ['loc' => route('techniciens.index'), 'priority' => '0.6'],
    ]], 200)
    ->header('Content-Type', 'application/xml'))->name('sitemap');
