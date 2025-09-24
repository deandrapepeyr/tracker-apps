@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-100">Detail History - {{ $shipment->tracking_number }}</h2>
        <a href="{{ route('admin.history.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M19 12H5m7-7l-7 7 7 7"/></svg>
            Kembali
        </a>
    </div>

    <div class="p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <div class="text-sm text-slate-200/80">No AWB</div>
                <div class="font-semibold">{{ $shipment->tracking_number }}</div>
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Penerima</div>
                <div class="font-semibold">{{ $shipment->receiver_name }}</div>
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Kurir</div>
                <div class="font-semibold">{{ $shipment->courier }}</div>
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Service</div>
                <div class="font-semibold">{{ $shipment->service_code }}</div>
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Delivered At</div>
                <div class="font-semibold">{{ optional($shipment->delivered_at)->format('d M Y H:i') }}</div>
            </div>
        </div>
    </div>

    <div class="p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
        <h3 class="text-lg font-semibold mb-4">Proses Barang</h3>
        <div class="space-y-6">
            @forelse($shipment->events as $event)
            <div class="relative pl-6 border-l border-white/20">
                <div class="absolute -left-2 w-4 h-4 {{ $loop->last ? 'bg-green-500' : 'bg-white/40' }} rounded-full"></div>
                <div>
                    <div class="font-semibold">{{ $event->event_time->timezone(config('app.timezone'))->translatedFormat('l, d F Y') }}</div>
                    <div class="text-sm text-slate-200/90">{{ $event->status }}</div>
                    <div class="text-xs text-slate-200/70">{{ $event->event_time->timezone(config('app.timezone'))->format('H:i') }} WIB • {{ $event->location }}</div>
                    @if($event->note)
                        <div class="mt-1 text-sm bg-white/10 border border-white/20 p-2 rounded">{{ $event->note }}</div>
                    @endif
                    @if($event->proof_path)
                        <div class="mt-2"><img src="{{ asset('storage/'.$event->proof_path) }}" class="w-40 h-28 object-cover rounded" alt="Bukti" /></div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-sm text-slate-200/80">Tidak ada event.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection




