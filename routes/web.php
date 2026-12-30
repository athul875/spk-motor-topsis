<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\TopsisController;
use Illuminate\Support\Facades\Route;

// 1. Dashboard / Home
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Dataset & CRUD Motor
Route::resource('dataset', MotorController::class)
    ->parameters(['dataset' => 'motorS'])
    ->except(['show']);
Route::post('dataset/import', [MotorController::class, 'import'])->name('dataset.import');

// 3. Criteria Settings
Route::get('kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
Route::post('kriteria', [KriteriaController::class, 'update'])->name('kriteria.update');
Route::post('kriteria/reset', [KriteriaController::class, 'reset'])->name('kriteria.reset');

// 4. TOPSIS Calculation & Results
Route::get('calculation', [TopsisController::class, 'calculation'])->name('topsis.calculation');
Route::get('results', [TopsisController::class, 'results'])->name('topsis.results');
Route::get('results/export', [TopsisController::class, 'exportCsv'])->name('topsis.export');