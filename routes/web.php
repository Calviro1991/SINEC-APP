<?php

use App\Http\Controllers\CommuneController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\ProvinceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
   return view('dashboard.index');
});

/* =====================
   PROVINCES
===================== */
Route::resource('provinces', ProvinceController::class);

/* =====================
   MUNICIPALITIES
===================== */
Route::resource('municipalities', MunicipalityController::class);

/* drill-down: province → municipalities */
Route::get('/provinces/{province}/municipalities', [MunicipalityController::class, 'index'])
   ->name('provinces.municipalities.index');

/* =====================
   COMMUNES
===================== */

/* drill-down: municipality → communes */
Route::get('/municipalities/{municipality}/communes', [CommuneController::class, 'index'])
   ->name('municipalities.communes.index');

require __DIR__ . '/UserRoute.php';
