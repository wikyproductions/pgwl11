<?php
use App\Http\Controllers\PointsController;
use App\Http\Controllers\PolylinesController;
use App\Http\Controllers\PolygonController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/', [PageController::class, 'landingpage'])->name('home');

Route::get('/peta', [PageController::class, 'peta'])
->middleware(['auth', 'verified'])
->name('peta');

Route::get('/tabel', [PageController::class, 'tabel'])->name('tabel');

//Points
Route::post('/store-points', [\App\Http\Controllers\PointsController::class, 'store'])->name('points.store');
Route::delete('/delete-point/{id}', [\App\Http\Controllers\PointsController::class, 'destroy'])->name('points.delete');
Route::get('/edit-point/{id}', [\App\Http\Controllers\PointsController::class, 'edit'])->name('points.edit');
Route::patch('/update-points/{id}', [\App\Http\Controllers\PointsController::class, 'update'])->name('points.update');

//Polylines
Route::post('/store-polylines', [\App\Http\Controllers\PolylinesController::class, 'store'])->name('polylines.store');
Route::delete('/delete-polylines/{id}', [\App\Http\Controllers\PolylinesController::class, 'destroy'])->name('polylines.delete');
Route::get('/edit-polylines/{id}', [\App\Http\Controllers\PolylinesController::class, 'edit'])->name('polylines.edit');
Route::patch('/update-polylines/{id}', [\App\Http\Controllers\PolylinesController::class, 'update'])->name('polylines.update');

//Polygon
Route::post('/store-polygon', [\App\Http\Controllers\PolygonController::class, 'store'])->name('polygon.store');
Route::delete('/delete-polygon/{id}', [\App\Http\Controllers\PolygonController::class, 'destroy'])->name('polygon.delete');
Route::get('/edit-polygon/{id}', [\App\Http\Controllers\PolygonController::class, 'edit'])->name('polygon.edit');
Route::patch('/update-polygon/{id}', [\App\Http\Controllers\PolygonController::class, 'update'])->name('polygon.update');


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
