<?php

use Illuminate\Support\Facades\Route;
use	App\Http\Controllers\ProfilController;
use App\Http\Controllers\MapelController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/profil',	
[ProfilController::class,	'index']);


Route::get('/halo',	function	()	{
     return	"Halo,	ini halaman panggilan awal  "; 
});

Route::get('/sapa/{nama}',	[ProfilController::class,	'sapa'
]);

Route::get('/mapel', [MapelController::class, 'index']);