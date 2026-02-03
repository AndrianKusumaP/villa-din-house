<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InHouseController;
use App\Http\Controllers\CheckOutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ReservationExtendController;

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('rooms', RoomController::class);

    Route::controller(ReservationController::class)->group(function () {
        Route::get('/reservations', 'create')->name('reservations.create');
        Route::post('/reservations', 'store');

        Route::get('/data-reservations', 'index')->name('data-reservations.index');
        Route::put('/data-reservations/{id}', 'update')->name('data-reservations.update');
        Route::delete('/data-reservations/{id}', 'destroy')->name('data-reservations.destroy');
        Route::get('/data-reservations/filter', 'filter')->name('data-reservations.filter');
    });

    Route::controller(AvailabilityController::class)->group(function () {
        Route::get('/availability', 'index');
        Route::post('/availability/check', 'check')->name('availability.check');
    });

    Route::controller(CheckInController::class)
        ->prefix('check-in')
        ->name('checkin.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{id}', 'store')->name('store');
            Route::get('/filter', 'filter')->name('filter');
        });

    Route::controller(CheckOutController::class)
        ->prefix('check-out')
        ->name('checkout.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{id}', 'store')->name('store');
            Route::get('/filter', 'filter')->name('filter');
        });

    Route::controller(InHouseController::class)
        ->prefix('in-house')
        ->name('in-house.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/filter', 'filter')->name('filter');
        });

    Route::controller(ReservationExtendController::class)
        ->prefix('extend')
        ->name('extend.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{id}', 'store')->name('store');
            Route::get('/filter', 'filter')->name('filter');
        });

    Route::controller(ExpenseController::class)
        ->prefix('expense')
        ->name('expense.')
        ->group(function () {
            Route::get('/filter', 'filter')->name('filter');
            Route::post('/category', 'storeCategory')->name('category.store');
            Route::delete('/category/{id}', 'destroyCategory')->name('category.destroy');
        });

    Route::resource('expense', ExpenseController::class);

    Route::prefix('report')
        ->name('report.')
        ->controller(ReportController::class)
        ->group(function () {
            Route::get('/', 'financial')->name('financial');
            Route::get('/export', 'export')->name('export');
        });
});
