<?php

use App\Http\Controllers\DonaturController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\PembayaranController; // ← TAMBAH INI
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\cekAdmin;
use App\Http\Middleware\cekLogin;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    return view('index');
});

// Tampilan donasi dan data donatur
Route::get('/donasi', [CampaignController::class, 'donasi']); // ← PERBAIKI: hapus duplikat

Route::get('/donatur', [DonaturController::class, 'tampildonatur']);

// Public tampil campaign
Route::get('/campaign', [CampaignController::class, 'public'])
    ->name('campaign.public');


/*
|--------------------------------------------------------------------------
| PEMBAYARAN ROUTES (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware([cekLogin::class])->group(function () {
    // Tampil form pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])
        ->name('pembayaran');

    // Proses pembayaran/donasi
    Route::post('/pembayaran/proses', [PembayaranController::class, 'proses'])
        ->name('pembayaran.proses');
});


/*
|--------------------------------------------------------------------------
| DONATUR RESOURCE (UNTUK BACKWARD COMPATIBILITY)
|--------------------------------------------------------------------------
*/

Route::resource('donaturs', DonaturController::class);


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([cekAdmin::class])->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [DonaturController::class, 'index']);

    // CRUD Campaign
    Route::resource('campaigns', CampaignController::class);
});


/*
|--------------------------------------------------------------------------
| AUTH / SESSION
|--------------------------------------------------------------------------
*/

Route::get('/session', [SessionController::class, 'index']);
Route::post('/session/login', [SessionController::class, 'login']);

Route::get('/session/register', [SessionController::class, 'register']);
Route::post('/session/create', [SessionController::class, 'create']);

Route::get('/session/logout', [SessionController::class, 'logout']);
