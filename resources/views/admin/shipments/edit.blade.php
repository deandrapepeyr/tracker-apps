@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-100">Kelola Shipment - {{ $shipment->tracking_number }}</h2>
        <a href="{{ route('admin.shipments.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 12H5m7-7l-7 7 7 7"/>
            </svg>
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded border border-green-400/40 bg-green-500/10 text-green-200">{{ session('success') }}</div>
    @endif

    <div class="p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
        <form method="POST" action="{{ route('admin.shipments.update', $shipment) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div>
                <div class="text-sm text-slate-200/80">No AWB</div>
                <input id="tracking_number" name="tracking_number" value="{{ $shipment->tracking_number }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly />
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Kurir (opsional)</div>
                <input id="courier" name="courier" value="{{ old('courier', $shipment->courier) }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100 placeholder-slate-200/70" />
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Service Code (opsional)</div>
                <input id="service_code" name="service_code" value="{{ old('service_code', $shipment->service_code) }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100 placeholder-slate-200/70" />
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Tanggal Pengiriman</div>
                <input type="date" id="shipped_at" name="shipped_at" value="{{ old('shipped_at', optional($shipment->shipped_at)->format('Y-m-d')) }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100 placeholder-slate-200/70" />
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Nama Pengirim</div>
                <input id="sender_name" name="sender_name" value="{{ $shipment->sender_name }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly />
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Nama Penerima</div>
                <input id="receiver_name" name="receiver_name" value="{{ $shipment->receiver_name }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly />
            </div>
            <div class="md:col-span-2">
                <div class="text-sm text-slate-200/80">Alamat Asal</div>
                <textarea name="origin_address" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly>{{ $shipment->origin_address }}</textarea>
            </div>
            <div class="md:col-span-2">
                <div class="text-sm text-slate-200/80">Alamat Tujuan</div>
                <textarea name="destination_address" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly>{{ $shipment->destination_address }}</textarea>
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Status Terakhir</div>
                <input id="last_status" name="last_status" value="{{ $shipment->last_status }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly />
            </div>
            <div>
                <div class="text-sm text-slate-200/80">Lokasi Terakhir</div>
                <input id="last_location" name="last_location" value="{{ $shipment->last_location }}" class="p-2 bg-white/10 border border-white/30 rounded w-full text-slate-100" readonly />
            </div>
            <input type="datetime-local" name="eta" value="{{ optional($shipment->eta)->format('Y-m-d\TH:i') }}" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100" readonly />
            <div class="md:col-span-2 flex items-center gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
                <button type="submit" form="delete-form" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200" onclick="return confirm('Hapus shipment ini?')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus Shipment
                </button>
            </div>
        </form>
        <form id="delete-form" method="POST" action="{{ route('admin.shipments.destroy', $shipment) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>

    <div class="p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
        <h3 class="font-semibold mb-3">Update Status Baru</h3>
        <form method="POST" action="{{ route('admin.shipments.addEvent', $shipment) }}" class="grid grid-cols-1 md:grid-cols-5 gap-3" enctype="multipart/form-data">
            @csrf
            <input type="datetime-local" name="event_time" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" required />
            <input name="status" placeholder="Status" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" list="status-presets" required />
            <input name="location" placeholder="Lokasi" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" required />
            <input name="note" placeholder="Catatan (opsional)" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" />
            <input type="file" name="proof" accept="image/*" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 file:mr-3 file:py-2 file:px-3 file:rounded file:border-0 file:bg-white/20 file:text-slate-900" />
            <div class="md:col-span-5">
                <button class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambahkan Baris Status
                </button>
            </div>
        </form>

        <datalist id="status-presets">
            <option value="Shipment Received at Origin"></option>
            <option value="Arrived at Warehouse"></option>
            <option value="Out for Delivery"></option>
            <option value="Delivered to Recipient"></option>
        </datalist>

        <div class="mt-6 space-y-6">
            @foreach($shipment->events as $event)
                <div class="relative pl-6 border-l border-white/20">
                    <div class="absolute -left-2 w-4 h-4 rounded-full {{ $loop->first ? 'bg-green-500' : 'bg-white/40' }}"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="font-semibold">{{ $event->status }}</div>
                            <div class="text-sm text-slate-200/90">{{ $event->location }}</div>
                            <div class="text-xs text-slate-200/70">{{ $event->event_time->format('d M Y, H:i') }}</div>
                            @if($event->note)
                                <div class="mt-1 text-sm bg-white/10 border border-white/20 p-2 rounded">{{ $event->note }}</div>
                            @endif
                            @if($event->proof_path)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$event->proof_path) }}" alt="Bukti" class="w-32 h-24 object-cover rounded" />
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 text-sm" onclick="toggleEdit('e{{ $event->id }}')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.shipments.deleteEvent', [$shipment, $event]) }}" onsubmit="return confirm('Hapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="inline-flex items-center gap-1 px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                    <div id="e{{ $event->id }}" class="mt-3 hidden">
                        <form method="POST" action="{{ route('admin.shipments.updateEvent', [$shipment, $event]) }}" class="grid grid-cols-1 md:grid-cols-5 gap-3" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="datetime-local" name="event_time" value="{{ $event->event_time->format('Y-m-d\TH:i') }}" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100" required />
                            <input name="status" value="{{ $event->status }}" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100" list="status-presets" required />
                            <input name="location" value="{{ $event->location }}" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100" required />
                            <input name="note" value="{{ $event->note }}" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100" />
                            <input type="file" name="proof" accept="image/*" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 file:mr-3 file:py-2 file:px-3 file:rounded file:border-0 file:bg-white/20 file:text-slate-900" />
                            <div class="md:col-span-5">
                                <button class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

<script>
function toggleEdit(id){ const el=document.getElementById(id); if(!el) return; el.classList.toggle('hidden'); if(!el.classList.contains('hidden')){ el.scrollIntoView({behavior:'smooth', block:'center'}); } }
</script>


