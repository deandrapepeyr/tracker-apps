<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [TrackingController::class, 'viewTrack'])->name('tracking.view');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Graceful GET logout handler to avoid 419 when accessed via link or refresh
Route::get('/logout', function () {
    if (Auth::check()) {
        request()->setMethod('POST');
        return app(\App\Http\Controllers\AuthController::class)->logout(request());
    }
    return redirect('/');
});

Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('shipments', AdminShipmentController::class)->except(['show']);
    Route::post('shipments/{shipment}/success', [AdminShipmentController::class, 'markSuccess'])->name('shipments.success');
    Route::get('history', [AdminShipmentController::class, 'history'])->name('history.index');
    Route::get('history/{shipment}', [AdminShipmentController::class, 'showHistory'])->name('history.show');
    Route::get('history/export-pdf', [AdminShipmentController::class, 'exportHistoryPdf'])->name('history.export');
    Route::post('shipments/{shipment}/events', [AdminShipmentController::class, 'addEvent'])->name('shipments.addEvent');
    Route::delete('shipments/{shipment}/events/{event}', [AdminShipmentController::class, 'deleteEvent'])->name('shipments.deleteEvent');
    Route::put('shipments/{shipment}/events/{event}', [AdminShipmentController::class, 'updateEvent'])->name('shipments.updateEvent');
});

