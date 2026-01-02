<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ParametersController;
use App\Http\Controllers\ExportAsDocProcedureController;
use App\Http\Controllers\ExportForeignDocProcedureController;
use App\Http\Controllers\StatsPageController;
use App\Http\Controllers\OtherController;
use App\Http\Controllers\DocumentsController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\Admin\AdminUserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::controller(PagesController::class)->group(function () {
        Route::get('/paletes', 'paletes')->name('paletes');
        Route::get('/notes', 'notes')->name('notes');
        Route::get('/billing-export', 'billingExport')->name('billing-export');
        Route::get('/billing-import', 'billingImport')->name('billing-import');
        Route::get('/commute', 'commute')->name('commute');
        Route::get('/delivery', 'delivery')->name('delivery');
        Route::get('/pir', 'pir')->name('pir');
        Route::get('/tracing', 'tracing')->name('tracing');
        Route::get('/gatepass', 'gatepass')->name('gatepass');
        Route::get('/mail', 'mail')->name('mail');
        Route::get('/earnings', 'earnings')->name('earnings');
        Route::get('/flights', 'flights')->name('flights');
        Route::get('/flight-export', 'flightAnnouncementsExport')->name('flight-export');
        Route::get('/flight-import', 'flightImports')->name('flight-import');
        Route::get('/declarations', 'declarations')->name('declarations');
        Route::get('/salary', 'salaries')->name('salaries.');
        Route::get('/uld', 'uld')->name('uld');
        Route::get('/locations', 'locations')->name('locations');
        Route::get('/import', 'import')->name('import');
        Route::get('/working-hours', 'workingHours')->name('working-hours');
        Route::get('/schedule', 'schedule')->name('schedule');
    });
    Route::get('/documents', [DocumentsController::class, 'documents'])->name('documents');
    Route::get('/parameters', [ParametersController::class, 'index'])->name('parameters');
    Route::get('/other', [OtherController::class, 'index'])->name('other');
    Route::get('/stats', [StatsPageController::class, 'index'])->name('stats.page');
    Route::get('/export-airserbia', [ExportAsDocProcedureController::class, 'index'])->name('export-airserbia');
    Route::get('/export-foreign', [ExportForeignDocProcedureController::class, 'index'])->name('export-foreign');
    // DASHBOARDS
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/magacin', function () {
            return view('pages.dashboard.magacin');
        })->name('dashboard-magacin');
        Route::get('/spedicije', function () {
            return view('pages.dashboard.spedicije');
        })->name('dashboard-spedicije');
        Route::get('/avio-kompanije', function () {
            return view('pages.dashboard.avio-kompanije');
        })->name('dashboard-avio-kompanije');
    });
    // ADMIN
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('pages.admin.home');
        })->name('admin-dashboard-magacin');

        Route::get('/flight-export', function () {
            return view('pages.flight-export');
        })->name('admin-flight-export');

        Route::get('/flight-import', function () {
            return view('pages.flight-import');
        })->name('admin-flight-import');

        Route::get('/paletes', function () {
            return view('pages.paletes');
        })->name('admin-paletes');

        Route::get('/declarations', function () {
            return view('pages.declarations');
        })->name('admin-declarations');

        Route::get('/locations', function () {
            return view('pages.locations');
        })->name('admin-locations');

        Route::get('/notes', function () {
            return view('pages.notes');
        })->name('admin-notes');
    });

    Route::middleware(['auth', 'approved', 'role:super-admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/users/pending', [UserApprovalController::class, 'index'])
                ->name('users.pending');

            Route::post('/users/{user}/approve', [UserApprovalController::class, 'approve'])
                ->name('users.approve');

            Route::post('/users/{user}/reject', [UserApprovalController::class, 'reject'])
                ->name('users.reject');
        });

    Route::middleware(['auth', 'approved', 'role:super-admin|admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/users', [AdminUserController::class, 'index'])
                ->name('users.index');
        });


});

require __DIR__ . '/auth.php';
