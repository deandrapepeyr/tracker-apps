@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="text-2xl font-bold text-slate-100">Management Shipments</h2>
        <a href="{{ route('admin.shipments.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Shipment Baru
        </a>
    </div>

    <div class="p-3 sm:p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg overflow-x-auto text-slate-100">
        <table class="min-w-full text-xs sm:text-sm">
            <thead>
                <tr class="text-left text-gray-600">
                    <th class="py-2">No AWB</th>
                    <th class="py-2 hidden sm:table-cell">Kurir</th>
                    <th class="py-2">Penerima</th>
                    <th class="py-2 hidden md:table-cell">Status</th>
                    <th class="py-2 text-right"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($shipments as $s)
                <tr class="border-t">
                    <td class="py-2 whitespace-nowrap">{{ $s->tracking_number }}</td>
                    <td class="py-2 whitespace-nowrap hidden sm:table-cell">{{ $s->courier && $s->courier !== 'Tidak Diketahui' ? $s->courier : '-' }}</td>
                    <td class="py-2">{{ $s->receiver_name }}</td>
                    <td class="py-2 hidden md:table-cell">{{ $s->last_status }}</td>
                    <td class="py-2 text-right whitespace-nowrap">
                        <a href="{{ route('admin.shipments.edit', $s) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                            </svg>
                            Kelola
                        </a>
                        @if(str_contains(strtolower($s->last_status),'deliver') || $s->delivered_at)
                        <form method="POST" action="{{ route('admin.shipments.success', $s) }}" class="inline">
                            @csrf
                            <button class="inline-flex items-center gap-1 px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 ml-2">Shipment Success</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $shipments->links() }}</div>
    </div>
</div>
@endsection