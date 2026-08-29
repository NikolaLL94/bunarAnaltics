<?php

use App\Http\Controllers\BunarController;
use App\Http\Controllers\BunarFrekvencijaController;
use App\Http\Controllers\ProtokController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Bunar
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\MetricsController;
use App\Http\Controllers\PotrosnjaController;
// Route::redirect('/', '/bunari');

Route::get('/', function () {
    return view('home');
})->name('home');


Route::resource('bunari', BunarController::class)
    ->parameters([
        'bunari' => 'bunar',
    ]);


Route::get('/metrike', [MetricsController::class, 'index'])
    ->name('metrike.index');

/*
|--------------------------------------------------------------------------
| Frekvencije i protok
|--------------------------------------------------------------------------
*/

Route::prefix('bunari/{bunar}')->group(function () {

    // Frekvencije
    Route::get('frekvencije/create', [BunarFrekvencijaController::class, 'create'])
        ->name('frekvencije.create');

    Route::post('frekvencije', [BunarFrekvencijaController::class, 'store'])
        ->name('frekvencije.store');

    Route::get('frekvencije/{frekvencija}/edit', [BunarFrekvencijaController::class, 'edit'])
        ->name('frekvencije.edit');

    Route::put('frekvencije/{frekvencija}', [BunarFrekvencijaController::class, 'update'])
        ->name('frekvencije.update');

    Route::delete('frekvencije/{frekvencija}', [BunarFrekvencijaController::class, 'destroy'])
        ->name('frekvencije.destroy');


    Route::get('potrosnje/create', [PotrosnjaController::class, 'create'])
        ->name('potrosnja.create');

    Route::post('potrosnje', [PotrosnjaController::class, 'store'])
        ->name('potrosnja.store');

    Route::get('potrosnje/{potrosnja}/edit', [PotrosnjaController::class, 'edit'])
        ->name('potrosnja.edit');

    Route::put('potrosnje/{potrosnja}', [PotrosnjaController::class, 'update'])
        ->name('potrosnja.update');

    Route::delete('potrosnje/{potrosnja}', [PotrosnjaController::class, 'destroy'])
        ->name('potrosnja.destroy');
});

