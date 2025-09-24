@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div id="success-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-2xl shadow-xl border border-green-200 w-[90vw] max-w-md p-5 text-center">
                <div class="mx-auto mb-3 w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" viewBox="0 0 24 24" fill="currentColor"><path d="M9 12l2 2 4-4 1.5 1.5-5.5 5.5L7.5 13.5 9 12z"/></svg>
                </div>
                <div class="text-lg font-semibold text-green-700">{{ session('success') }}</div>
                <div class="mt-2 text-sm text-gray-600">Data berhasil disimpan.</div>
                <div class="mt-4">
                    <button onclick="document.getElementById('success-modal').remove()" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">OK</button>
                </div>
            </div>
        </div>
        <script>window.addEventListener('keydown',e=>{if(e.key==='Escape'){const m=document.getElementById('success-modal');m&&m.remove();}})</script>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4">
        <div class="p-4 sm:p-5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
            <div class="text-sm text-slate-200/80">Total Shipments</div>
            <div class="mt-1 text-xl sm:text-2xl font-semibold">{{ $totalShipments }}</div>
        </div>
        <div class="p-4 sm:p-5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
            <div class="text-sm text-slate-200/80">Events Today</div>
            <div class="mt-1 text-xl sm:text-2xl font-semibold">{{ $todayEvents }}</div>
        </div>
        <div class="p-4 sm:p-5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
            <div class="text-sm text-slate-200/80">In Transit</div>
            <div class="mt-1 text-xl sm:text-2xl font-semibold">{{ $inTransit }}</div>
        </div>
    </div>

    <div class="p-4 sm:p-5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Latest Shipments</h2>
            <a href="{{ route('admin.shipments.index') }}" class="text-blue-300 hover:text-blue-200 text-xs sm:text-sm">View all</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-xs sm:text-sm">
                <thead>
                    <tr class="text-left text-slate-200/80">
                        <th class="py-2">No AWB</th>
                        <th class="py-2">Kurir</th>
                        <th class="py-2">Penerima</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestShipments as $s)
                    <tr class="border-t border-white/20">
                        <td class="py-2">{{ $s->tracking_number }}</td>
                        <td class="py-2">{{ $s->courier }}</td>
                        <td class="py-2">{{ $s->receiver_name }}</td>
                        <td class="py-2">{{ $s->last_status }}</td>
                        <td class="py-2">{{ $s->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection











