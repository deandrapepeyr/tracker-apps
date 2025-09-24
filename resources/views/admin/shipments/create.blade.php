@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-100">Tambah Shipment Baru</h2>
        <a href="{{ route('admin.shipments.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 12H5m7-7l-7 7 7 7"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
        <form method="POST" action="{{ route('admin.shipments.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <input name="tracking_number" placeholder="No AWB" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" required />
            <input name="courier" placeholder="Kurir (opsional)" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" />
            <input name="service_code" placeholder="Service Code (opsional)" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" />
            <input type="date" name="shipped_at" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" />
            <input name="sender_name" placeholder="Nama Pengirim" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" required />
            <input name="receiver_name" placeholder="Nama Penerima" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" required />
            <textarea name="origin_address" placeholder="Alamat Asal" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70 md:col-span-2" required></textarea>
            <textarea name="destination_address" placeholder="Alamat Tujuan" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70 md:col-span-2" required></textarea>
            <input name="last_status" placeholder="Status Terakhir" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" list="status-presets" required />
            <input name="last_location" placeholder="Lokasi Terakhir" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" required />
            <input type="datetime-local" name="eta" class="p-2 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70" />
            <div class="md:col-span-2 flex gap-3">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Shipment
                </button>
                <a href="{{ route('admin.shipments.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 12H5m7-7l-7 7 7 7"/>
                    </svg>
                    Batal
                </a>
            </div>
        </form>
    </div>
    <datalist id="status-presets">
        <option value="Shipment Received at Origin"></option>
        <option value="Arrived at Warehouse"></option>
        <option value="Out for Delivery"></option>
        <option value="Delivered to Recipient"></option>
    </datalist>
</div>
@endsection


