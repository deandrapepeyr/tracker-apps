<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingEvent;

class DashboardController extends Controller
{
    public function index()
    {
        $totalShipments = Shipment::count();
        $todayEvents = TrackingEvent::whereDate('created_at', today())->count();
        $inTransit = Shipment::where('last_status', 'like', '%kirim%')->count();
        $latestShipments = Shipment::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact('totalShipments', 'todayEvents', 'inTransit', 'latestShipments'));
    }
}























