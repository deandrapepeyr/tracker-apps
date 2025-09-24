@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-100">History Shipments</h2>
        <a href="{{ route('admin.shipments.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 12H5m7-7l-7 7 7 7"/>
            </svg>
            Kembali
        </a>
    </div>

    <div class="p-3 sm:p-4 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg overflow-x-auto text-slate-100">
        <div class="mb-2 sm:mb-3 flex items-center justify-end">
            <a href="{{ route('admin.history.export', request()->only(['awb','date','month','year'])) }}" class="inline-flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2 text-xs sm:text-sm bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white rounded shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l4 4h-3v6h-2V7H8l4-4zm-7 14h14v2H5v-2z"/></svg>
                Export CSV
            </a>
        </div>
        <form method="GET" action="{{ route('admin.history.index') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-2 mb-3 sm:mb-4 items-stretch">
            <input type="text" name="awb" value="{{ $awb ?? '' }}" placeholder="Cari No AWB" class="px-3 py-2 text-xs sm:text-sm bg-white/40 backdrop-blur-md border border-white/60 rounded text-slate-900 placeholder-slate-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-300" />
            <div class="relative">
                <input type="date" name="date" value="{{ $date ?? '' }}" class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm bg-white/40 backdrop-blur-md border border-white/60 rounded text-slate-900 placeholder-slate-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-300" />
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-700" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2a1 1 0 0 0-1 1v1H5a3 3 0 0 0-3 3v11a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3h-1V3a1 1 0 1 0-2 0v1H8V3a1 1 0 0 0-1-1Zm12 8H5v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8Z"/></svg>
            </div>
            <div class="relative">
                <select name="month" class="w-full appearance-none pl-3 pr-8 py-2 text-xs sm:text-sm bg-white/40 backdrop-blur-md border border-white/60 rounded text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-300">
                <option value="">Bulan</option>
                @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ (int)($month ?? 0) === $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create(null,$m,1)->translatedFormat('F') }}</option>
                @endfor
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-700" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.188l3.71-3.96a.75.75 0 1 1 1.08 1.04l-4.24 4.53a.75.75 0 0 1-1.08 0L5.21 8.27a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
            </div>
            <div class="relative">
                <select name="year" class="w-full appearance-none pl-3 pr-8 py-2 text-xs sm:text-sm bg-white/40 backdrop-blur-md border border-white/60 rounded text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-300">
                <option value="">Tahun</option>
                @for($y=now()->year;$y>=now()->year-5;$y--)
                    <option value="{{ $y }}" {{ (int)($year ?? 0) === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-700" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.188l3.71-3.96a.75.75 0 1 1 1.08 1.04l-4.24 4.53a.75.75 0 0 1-1.08 0L5.21 8.27a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
            </div>
            <div class="flex gap-2">
                <button class="px-3 py-2 text-xs sm:text-sm bg-blue-600 hover:bg-blue-700 rounded text-white shadow-md">Filter</button>
                <a href="{{ route('admin.history.index') }}" class="px-3 py-2 text-xs sm:text-sm bg-gray-600 hover:bg-gray-700 rounded text-white shadow-md">Reset</a>
            </div>
        </form>
        <table class="min-w-full text-xs sm:text-sm">
            <thead>
                <tr class="text-left text-slate-200/80">
                    <th class="py-2">No AWB</th>
                    <th class="py-2">Penerima</th>
                    <th class="py-2 hidden sm:table-cell">Kurir</th>
                    <th class="py-2 hidden md:table-cell">Delivered At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $s)
                <tr class="border-t border-white/20">
                    <td class="py-2 whitespace-nowrap">
                        <a href="{{ route('admin.history.show', $s) }}" class="text-blue-300 hover:text-blue-200 underline decoration-dotted">{{ $s->tracking_number }}</a>
                    </td>
                    <td class="py-2">{{ $s->receiver_name }}</td>
                    <td class="py-2 hidden sm:table-cell">{{ $s->courier && $s->courier !== 'Tidak Diketahui' ? $s->courier : '-' }}</td>
                    <td class="py-2 hidden md:table-cell">{{ optional($s->delivered_at)->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-6 text-center text-slate-200/80">Belum ada shipment di history.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $shipments->links() }}</div>
    </div>
</div>
@endsection


