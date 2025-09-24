<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrackingController;

Route::get('/track/{awb}', [TrackingController::class, 'apiShow']);


