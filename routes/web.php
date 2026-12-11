<?php

use App\Http\Controllers\PrefectureController;
use App\Http\Controllers\ToDoController;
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
Route::prefix('prefectures/{prefecture}/wish')->group(function () {
    Route::get('/', [PrefectureController::class, 'wishindex'])
        ->name('prefecture.wish');
    Route::post('/', [PrefectureController::class, 'wishstore'])
        ->name('prefecture.wishstore');
    Route::put('/{wish}/update', [PrefectureController::class, 'wishupdate'])
        ->name('prefecture.wishupdate');
    Route::delete('/{wish}', [PrefectureController::class, 'wishdelete'])
        ->name('prefecture.wishdelete');
    Route::patch('/{wish}/done', [PrefectureController::class, 'wishdone'])
        ->name('prefecture.wishdone');
});

/**
 * 旅行CRUD
 */
Route::get('/trips/{prefecture}/create', [TripController::class, 'create'])
    ->name('trip.create');
Route::get('/trips/{trip}/edit', [TripController::class, 'edit'])
    ->name('trip.edit');

Route::get('/trips/{prefecture}', [TripController::class, 'index'])
    ->name('trip.index');
Route::get('/trips/{prefecture}/{trip}', [TripController::class, 'show'])
    ->name('trip.show');
Route::post('/trips/{prefecture}', [TripController::class, 'store'])
    ->name('trip.store');
Route::put('/trips/{trip}', [TripController::class, 'update'])
    ->name('trip.update');
Route::patch('/trips/{trip}/photos/{photo}/caption', [TripController::class, 'photoCaptionUpdate'])
    ->name('trip.photo.caption');
Route::delete('/trips/{trip}', [TripController::class, 'photoDestroy'])
    ->name('trip.photodelete');
Route::delete('/trips/{trip}', [TripController::class, 'memorabiliaDestroy'])
    ->name('trip.memorabiliadelete');
Route::delete('/trips/{trip}', [TripController::class, 'destroy'])
    ->name('trip.delete');

/**
 * 旅行ToDoCRUD
 */
Route::post('/trips/{prefecture}/trips/{trip}/todos', [ToDoController::class, 'store'])
    ->name('todo.store');
Route::put('/trips/{prefecture}/trips/{trip}/todos/{todo}', [ToDoController::class, 'update'])
    ->name('todo.update');
Route::delete('/trips/{prefecture}/trips/{trip}/todos/{todo}', [ToDoController::class, 'destroy'])
    ->name('todo.destroy');
Route::patch('/todos/{todo}/done', [ToDoController::class, 'done'])
    ->name('todo.done');
