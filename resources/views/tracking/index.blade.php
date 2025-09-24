@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6">
    <div class="p-4 sm:p-6 bg-white/10 backdrop-blur-md rounded-2xl shadow-lg border border-white/20 text-slate-100">
        <form method="GET" action="{{ route('tracking.view') }}" class="grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-2 sm:gap-3">
            <input name="awb" value="{{ old('awb', $queryTracking) }}" placeholder="Masukkan No AWB (contoh: TRK123456789)" class="w-full p-3 sm:p-3 rounded-lg bg-white/10 border border-white/30 text-slate-100 placeholder-slate-200/70 focus:outline-none focus:ring-2 focus:ring-blue-300/40 text-sm sm:text-base" />
            <button class="w-full sm:w-auto px-4 sm:px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm sm:text-base">Cek</button>
        </form>

        @if(!$shipment && $queryTracking && $notFound)
            <div class="mt-4 p-3 rounded-lg border border-yellow-300/40 bg-yellow-500/10 text-yellow-100">No AWB tidak ditemukan. Silakan periksa kembali nomor AWB Anda.</div>
            <script>window.addEventListener('DOMContentLoaded',()=>window.__toast('No AWB tidak ditemukan','warn'));</script>
        @endif

        <div class="mt-4 sm:mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 text-sm text-slate-100">
            <div class="p-3 sm:p-4 rounded-lg bg-white/10 backdrop-blur border border-white/20">
                <div class="font-semibold">Cepat & Real-time</div>
                <div class="text-slate-200/80 mt-1">Update status terkini pengiriman Anda.</div>
            </div>
            <div class="p-3 sm:p-4 rounded-lg bg-white/10 backdrop-blur border border-white/20">
                <div class="font-semibold">Akurat</div>
                <div class="text-slate-200/80 mt-1">Data diambil dari sistem internal kami.</div>
            </div>
            <div class="p-3 sm:p-4 rounded-lg bg-white/10 backdrop-blur border border-white/20">
                <div class="font-semibold">Aman</div>
                <div class="text-slate-200/80 mt-1">Tidak perlu login untuk cek status.</div>
            </div>
        </div>
    </div>

    @if($shipment)
        <div class="p-6 sm:p-6 bg-white/10 backdrop-blur-md rounded-2xl shadow-lg border border-white/20 text-slate-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <div class="text-sm text-slate-200/80">No AWB</div>
                    <div class="text-lg font-semibold flex flex-wrap items-center gap-2">{{ $shipment->tracking_number }} <button class="text-xs text-blue-300 hover:text-blue-200" onclick="navigator.clipboard&&navigator.clipboard.writeText('{{ $shipment->tracking_number }}')">Salin</button></div>
                    @if($shipment->courier && $shipment->courier !== 'Tidak Diketahui')
                        <div class="mt-3 text-sm text-slate-200/80">Kurir</div>
                        <div class="text-base text-slate-100">{{ $shipment->courier }}</div>
                    @endif
                    @if($shipment->eta)
                        <div class="mt-3 text-sm text-slate-200/80">Estimasi Tiba</div>
                        <div class="text-base text-slate-100">(Estimasi tiba {{ $shipment->eta->format('d M Y') }})</div>
                    @endif
                </div>
                <div class="md:text-right">
                    <div class="text-sm text-slate-200/80">Status</div>
                    <div class="text-lg font-semibold {{ str_contains(strtolower($shipment->last_status),'deliver') ? 'text-green-400' : 'text-slate-100' }}">{{ $shipment->last_status }}</div>
                    <div class="mt-3 grid grid-cols-1 gap-1 md:justify-items-end">
                        <div class="text-sm text-slate-200/80">Penerima</div>
                        <div class="text-base text-slate-100">{{ $shipment->receiver_name }}</div>
                        @if($shipment->service_code)
                            <div class="text-sm text-slate-200/80 mt-2">Service Code</div>
                            <div class="text-base text-slate-100">{{ $shipment->service_code }}</div>
                        @endif
                        @if($shipment->shipped_at)
                            <div class="text-sm text-slate-200/80 mt-2">Tanggal Pengiriman</div>
                            <div class="text-base text-slate-100">{{ $shipment->shipped_at->format('d F Y') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-6 bg-white/10 backdrop-blur-md rounded-2xl shadow-lg border border-white/20 text-slate-100">
            <h2 class="text-lg font-semibold mb-4">Riwayat Status</h2>
            <div class="space-y-6">
                @forelse($shipment->events as $event)
                    <div class="relative pl-6 border-l border-white/20">
                        <div class="absolute -left-2 w-4 h-4 {{ $loop->first ? 'bg-green-500' : 'bg-white/40' }} rounded-full"></div>
                        <div>
                            <div class="font-semibold">{{ $event->event_time->timezone(config('app.timezone'))->translatedFormat('l, d F Y') }}</div>
                            <div class="text-sm text-slate-200/90">{{ $event->status }}</div>
                            <div class="text-xs text-slate-200/70">{{ $event->event_time->timezone(config('app.timezone'))->format('H:i') }} WIB @if($shipment->courier && $shipment->courier !== 'Tidak Diketahui')• Kurir: {{ $shipment->courier }} @endif• {{ $event->location }}</div>
                            @if($event->note)
                                <div class="mt-1 text-sm bg-white/10 border border-white/20 p-2 rounded">{{ $event->note }}</div>
                            @endif
                            @if($event->proof_path)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$event->proof_path) }}" alt="Bukti" class="w-40 h-28 object-cover rounded" />
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-slate-200/80">Belum ada update tracking.</div>
                @endforelse
            </div>
        </div>
    @endif
</div>
@endsection