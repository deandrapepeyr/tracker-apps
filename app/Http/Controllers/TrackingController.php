<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function viewTrack(Request $request)
    {
        $queryTracking = $request->query('awb');
        $shipment = null;
        $notFound = false;

        if ($queryTracking) {
            $shipment = Shipment::with(['events'])->where('tracking_number', $queryTracking)->first();
            $notFound = $shipment === null;
        }

        return view('tracking.index', compact('shipment', 'notFound', 'queryTracking'));
    }

    public function apiShow(string $awb)
    {
        $shipment = Shipment::with(['events'])->where('tracking_number', $awb)->first();
        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'No AWB tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'shipment' => $shipment,
                'events' => $shipment->events,
            ],
        ]);
    }
}


