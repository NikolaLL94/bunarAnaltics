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


    // Protok
    Route::get('protok/create', [ProtokController::class, 'create'])
        ->name('protok.create');

    Route::post('protok', [ProtokController::class, 'store'])
        ->name('protok.store');

    Route::get('protok/{protok}/edit', [ProtokController::class, 'edit'])
        ->name('protok.edit');

    Route::put('protok/{protok}', [ProtokController::class, 'update'])
        ->name('protok.update');

    Route::delete('protok/{protok}', [ProtokController::class, 'destroy'])
        ->name('protok.destroy');
});

