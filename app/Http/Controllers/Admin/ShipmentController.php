<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::where('is_history', false)->orderByDesc('created_at')->paginate(10);
        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        return view('admin.shipments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tracking_number' => 'required|string|max:255|unique:shipments,tracking_number',
            'courier' => 'nullable|string|max:255',
            'service_code' => 'nullable|string|max:50',
            'shipped_at' => 'nullable|date',
            'sender_name' => 'required|string|max:255',
            'receiver_name' => 'required|string|max:255',
            'origin_address' => 'required|string|max:65535',
            'destination_address' => 'required|string|max:65535',
            'last_status' => 'required|string|max:65535',
            'last_location' => 'required|string|max:65535',
            'eta' => 'nullable|date',
        ]);

        // Set default values for nullable fields
        $data['courier'] = $data['courier'] ?? 'Tidak Diketahui';
        $data['service_code'] = $data['service_code'] ?? 'regular';
        $data['shipped_at'] = $data['shipped_at'] ? \Carbon\Carbon::parse($data['shipped_at']) : now();

        $shipment = Shipment::create($data);
        return redirect()->route('admin.dashboard')->with('success', 'Shipment created');
    }

    public function edit(Shipment $shipment)
    {
        $shipment->load(['events']);
        return view('admin.shipments.edit', compact('shipment'));
    }

    public function markSuccess(Shipment $shipment)
    {
        $shipment->is_history = true;
        $shipment->delivered_at = now();
        if (!str_contains(strtolower($shipment->last_status), 'deliver')) {
            $shipment->last_status = 'Delivered to Recipient';
        }
        $shipment->save();
        return redirect()->route('admin.history.index')->with('success', 'Shipment moved to history');
    }

    public function history(\Illuminate\Http\Request $request)
    {
        $query = Shipment::where('is_history', true);
        if ($request->filled('awb')) {
            $query->where('tracking_number', 'like', "%{$request->awb}%");
        }
        $year = $request->query('year');
        $month = $request->query('month');
        $date = $request->query('date');
        $awb = $request->query('awb');

        if ($year) {
            $query->whereYear('delivered_at', (int) $year);
        }
        if ($month) {
            $query->whereMonth('delivered_at', (int) $month);
        }
        if ($date) {
            $query->whereDate('delivered_at', $date);
        }

        if ($awb) {
            $query->where('tracking_number', 'like', "%$awb%");
        }

        $shipments = $query->orderByDesc('delivered_at')->paginate(10)->appends($request->query());
        return view('admin.shipments.history', compact('shipments', 'year', 'month', 'date', 'awb'));
    }

    public function exportHistoryPdf(\Illuminate\Http\Request $request)
    {
        try {
            $query = Shipment::where('is_history', true);
            if ($request->filled('year')) {
                $query->whereYear('delivered_at', (int) $request->year);
            }
            if ($request->filled('month')) {
                $query->whereMonth('delivered_at', (int) $request->month);
            }
            if ($request->filled('date')) {
                $query->whereDate('delivered_at', $request->date);
            }
            $shipments = $query->orderByDesc('delivered_at')->get();

            // Generate CSV instead of PDF for now
            $filename = 'tracking-history-'.now()->format('Ymd_His').'.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($shipments) {
                $file = fopen('php://output', 'w');
                
                // CSV Header
                fputcsv($file, ['No AWB', 'Penerima', 'Kurir', 'Delivered At', 'Service']);
                
                // CSV Data
                foreach ($shipments as $shipment) {
                    fputcsv($file, [
                        $shipment->tracking_number,
                        $shipment->receiver_name,
                        $shipment->courier,
                        $shipment->delivered_at ? $shipment->delivered_at->format('d M Y H:i') : '',
                        $shipment->service_code
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
            
        } catch (\Exception $e) {
            
            return redirect()->back()->with('error', 'Error generating export: ' . $e->getMessage());
        }
    }

    public function showHistory(Shipment $shipment)
    {
        if (!$shipment->is_history) {
            abort(404);
        }
        $shipment->load(['events' => function($q){ $q->orderBy('event_time'); }]);
        return view('admin.shipments.history_show', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'tracking_number' => 'required|string|max:255|unique:shipments,tracking_number,' . $shipment->id,
            'courier' => 'nullable|string|max:255',
            'service_code' => 'nullable|string|max:50',
            'shipped_at' => 'nullable|date',
            'sender_name' => 'required|string|max:255',
            'receiver_name' => 'required|string|max:255',
            'origin_address' => 'required|string|max:65535',
            'destination_address' => 'required|string|max:65535',
            'last_status' => 'required|string|max:65535',
            'last_location' => 'required|string|max:65535',
            'eta' => 'nullable|date',
        ]);

        // Set default values for nullable fields
        $data['courier'] = $data['courier'] ?? 'Tidak Diketahui';

        $shipment->update($data);
        return back()->with('success', 'Shipment updated');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('admin.shipments.index')->with('success', 'Shipment deleted');
    }

    public function addEvent(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'event_time' => 'required|date',
            'status' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'note' => 'nullable|string',
            'proof' => 'nullable|image|max:2048',
        ]);
        $data['shipment_id'] = $shipment->id;
        if ($request->hasFile('proof')) {
            $data['proof_path'] = $request->file('proof')->store('proofs', 'public');
        }
        TrackingEvent::create($data);

        // Optionally update last status/location
        $shipment->update([
            'last_status' => $data['status'],
            'last_location' => $data['location'],
        ]);

        return back()->with('success', 'Event added');
    }

    public function deleteEvent(Shipment $shipment, TrackingEvent $event)
    {
        if ($event->shipment_id !== $shipment->id) {
            abort(404);
        }
        $event->delete();
        return back()->with('success', 'Event deleted');
    }

    public function updateEvent(Request $request, Shipment $shipment, TrackingEvent $event)
    {
        if ($event->shipment_id !== $shipment->id) {
            abort(404);
        }
        $data = $request->validate([
            'event_time' => 'required|date',
            'status' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'note' => 'nullable|string',
            'proof' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('proof')) {
            $data['proof_path'] = $request->file('proof')->store('proofs', 'public');
        }
        $event->update($data);
        return back()->with('success', 'Event updated');
    }
}


