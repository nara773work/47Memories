<?php

use App\Http\Controllers\PrefectureController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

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

/**
 * 都道府県一覧表示
 */
Route::get('/prefectures', [PrefectureController::class, 'index'])
    ->name('prefecture.index');

/**
 * 都道府県ごとのWishリストCRUD
 */

/**
 * 旅行CRUD
 */
Route::get('/trips/{prefecture}', [TripController::class, 'index'])
    ->name('trips.index');
Route::get('/trips/{trips}', [TripController::class, 'show'])
    ->name('trips.show');
Route::get('/trips/create', [TripController::class, 'create'])
    ->name('trips.create');
Route::post('/trips/{trip}', [TripController::class, 'store'])
    ->name('trips.store');
Route::put('/trips/{trip}', [TripController::class, 'update'])
    ->name('trips.update');
Route::delete('/trips/{trip}', [TripController::class, 'photoDestroy'])
    ->name('trips.photodelete');
Route::delete('/trips/{trip}', [TripController::class, 'memorabiliaDestroy'])
    ->name('trips.memorabiliadelete');
Route::delete('/trips/{trip}', [TripController::class, 'destroy'])
    ->name('trips.delete');

/**
 * 旅行ToDoCRUD
 */
