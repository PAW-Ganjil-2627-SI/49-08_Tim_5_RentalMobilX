<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\PaketSewaController;
use App\Http\Controllers\DurasiSewaController;
use App\Http\Controllers\KetentuanPaketController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('drivers', DriverController::class);
Route::resource('armada', ArmadaController::class);

Route::prefix('admin')->group(function () {
    Route::resource('paket', PaketSewaController::class)
        ->parameters(['paket' => 'paket'])
        ->except(['show']);

    Route::resource('durasi', DurasiSewaController::class)
        ->parameters(['durasi' => 'durasi'])
        ->except(['show']);

    Route::resource('ketentuan', KetentuanPaketController::class)
        ->parameters(['ketentuan' => 'ketentuan'])
        ->except(['show']);
});











Route::get('/api/drivers', function () {
    return \App\Models\Driver::all();
});
