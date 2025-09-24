@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-5 sm:p-8 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl shadow-lg text-slate-100">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Masuk</h2>
        <a href="{{ route('tracking.view') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 12H5m7-7l-7 7 7 7"/>
            </svg>
            Kembali ke Cek AWB
        </a>
    </div>
    <form method="POST" action="{{ route('login.post') }}" class="space-y-3">
        @csrf
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full p-3 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70 focus:outline-none focus:ring-2 focus:ring-blue-300/40" required />
        <input type="password" name="password" placeholder="Password" class="w-full p-3 bg-white/10 border border-white/30 rounded text-slate-100 placeholder-slate-200/70 focus:outline-none focus:ring-2 focus:ring-blue-300/40" required />
        <label class="flex items-center gap-2 text-sm text-slate-200/90"><input type="checkbox" name="remember" class="accent-blue-600" /> Ingat saya</label>
        @if($errors->any())
            <div class="p-2 text-sm rounded border border-red-400/40 bg-red-500/10 text-red-200">{{ $errors->first() }}</div>
        @endif
        <button type="submit" class="w-full px-4 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">Login</button>
    </form>
</div>
@endsection
