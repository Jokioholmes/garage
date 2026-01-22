<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\ReparationController;
use App\Models\Vehicule;
use App\Models\Technicien;
use App\Models\Reparation;

Route::get('/', function () {
    return view('home', [
        'totalVehicules' => Vehicule::count(),
        'totalTechniciens' => Technicien::count(),
        'totalReparations' => Reparation::count(),
    ]);
})->name('home');

// Crée vehicules.index, vehicules.create, vehicules.store, etc.
Route::resource('vehicules', VehiculeController::class);

// Crée techniciens.index, techniciens.create, etc.
Route::resource('techniciens', TechnicienController::class);

// Crée reparations.index, reparations.create, etc.
Route::resource('reparations', ReparationController::class);