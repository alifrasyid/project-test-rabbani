<?php

use Illuminate\Support\Facades\Route;
use App\Models\Asset;
use App\Models\Pengguna;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\PenggunaController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('home', [
        'totalAset' => Asset::count(),
        'totalPengguna' => Pengguna::count()
    ]);
});

Route::resource('assets', AssetController::class);
Route::resource('pengguna', PenggunaController::class);
