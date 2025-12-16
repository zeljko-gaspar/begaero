<?php

use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\PaletesApiController;
use App\Http\Controllers\Api\NotesApiController;
use App\Http\Controllers\Api\EarningsApiController;
use App\Http\Controllers\Api\FlightsApiController;
use App\Http\Controllers\Api\DeclarationController;
use App\Http\Controllers\Api\FlightAnnouncementExportController;
use App\Http\Controllers\Api\FlightImportController;
use App\Http\Controllers\Api\SalaryController;
use App\Http\Controllers\Api\UldController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\WorkingHoursController;

// HOME
Route::controller(HomeController::class)->group(function () {
    Route::get('/home-imports', 'imports');
    Route::get('/home-exports', 'exports');
});
// EARNINGS
Route::post('/earnings', [EarningsApiController::class, 'calculate']);
// FLIGHTS
Route::get('/flights', [FlightsApiController::class, 'index']);
// PALETES
Route::prefix('paletes')->controller(PaletesApiController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::post('/reset', 'reset');
    Route::get('/archive', 'archive');
});
// NOTES
Route::prefix('notes')->controller(NotesApiController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::delete('/{id}', 'delete');
});
// DECLARATIONS
Route::prefix('declarations')->controller(DeclarationController::class)->group(function () {
    Route::get('/', 'getLast');
    Route::post('/', 'store');
});
// WORKING HOURS
Route::prefix('working-hours')->controller(WorkingHoursController::class)->group(function () {
    Route::get('/', 'index')->name('workingHours.index');
    Route::post('/update', 'updateAll')->name('workingHours.update');
});
// FLIGHT IMPORTS
Route::prefix('flight-imports')->controller(FlightImportController::class)->group(function () {
    Route::delete('/clear', action: 'clear'); // mora prva
    Route::get('/', 'index')->name('flight-imports.index');
    Route::get('/{id}', 'show');
    Route::post('/', 'store');
    Route::patch('/{id}/complete', 'complete');
    Route::delete('/{id}', 'destroy');
});
// FLIGHT EXPORTS
Route::prefix('flight-export')->controller(FlightAnnouncementExportController::class)->group(function () {
    Route::delete('/clear', 'clearAll'); // mora prva
    Route::get('/', 'index')->name('flight-export.index');
    Route::post('/', 'store');
    Route::put('/{id}', 'update');
    Route::patch('/{id}/complete', 'markComplete');
    Route::delete('/{id}', 'destroy');
});
// SALARY
Route::prefix('salary')->controller(SalaryController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::delete('/{id}', 'destroy');
});
// ULD
Route::prefix('uld')->controller(UldController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::put('/{id}', 'update');
    Route::put('/{id}/toggle', 'toggle');
    Route::delete('/{id}', 'destroy');
    Route::delete('/company/{company}/razduzeni', 'deleteRazduzeni');
});
// LOCATIONS
Route::prefix('locations')->controller(LocationController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::put('/{id}', 'update');
    Route::put('/{id}/toggle', 'toggle');
    Route::delete('/{id}', 'destroy');
});
// SCHEDULE
Route::prefix('schedule')->controller(ScheduleController::class)->group(function () {
    Route::post('/load', 'load')->name('schedule.load');
    Route::post('/update-day', 'update')->name('schedule.update');
});
// STATS
Route::prefix('stats')->controller(StatsController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
});
Route::get('/kofi-stats', [StatsController::class, 'kofi']);