<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Barang</title>
    @php($manifest = public_path('build/manifest.json'))
    @if(file_exists($manifest))
        @vite(['resources/css/app.css','resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script>
        window.__toast = (msg, type = 'info') => {
            const wrap = document.getElementById('toast-root') || (()=>{const w=document.createElement('div');w.id='toast-root';w.className='fixed top-4 right-4 z-50 space-y-2';document.body.appendChild(w);return w;})();
            const bg = type==='success'?'bg-green-600':type==='error'?'bg-red-600':type==='warn'?'bg-yellow-600':'bg-gray-800';
            const el = document.createElement('div');
            el.className = bg + ' text-white rounded shadow px-4 py-2 text-sm animate-fade-in';
            el.textContent = msg;
            wrap.appendChild(el);
            setTimeout(()=>{el.classList.add('opacity-0');setTimeout(()=>el.remove(),300);},3000);
        }
    </script>
    <style>
        .animate-fade-in{animation:fadein .2s ease-out}
        @keyframes fadein{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
    </style>
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
        <header class="relative mb-6 sm:mb-8 rounded-xl bg-white/50 backdrop-blur-md border border-white/50 shadow-lg px-4 sm:px-6 py-3 flex flex-col sm:flex-row sm:items-center justify-center sm:justify-between gap-3">
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-center sm:justify-start gap-3 min-w-0">
                    <div class="h-8 w-8 sm:h-10 sm:w-10 bg-blue-600 rounded flex items-center justify-center text-white font-bold text-xs sm:text-sm">PT</div>
                    <div class="min-w-0">
                        <h1 class="text-lg sm:text-2xl font-semibold truncate">PT Buana Cahaya Raya Tracker</h1>
                        <p class="text-xs sm:text-sm text-gray-800">Lacak status pengiriman Anda secara real-time</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-center sm:justify-end gap-2">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <div class="hidden md:block" id="bg-inline">
                            <div class="flex items-center gap-2" id="bg-inline-bar">
                                <button id="btn-bg-toggle" class="px-3 py-2 rounded-lg text-sm bg-white/20 hover:bg-white/30 border border-white/30 text-gray-800">Background</button>
                            </div>
                            <div class="hidden items-center gap-2" id="bg-inline-controls">
                                <input id="bg-image-url" type="url" placeholder="https://contoh.com/gambar.jpg" class="w-72 p-2 border border-gray-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-200" />
                                <button id="bg-apply" class="px-3 py-2 rounded text-sm bg-blue-600 hover:bg-blue-700 text-white">Terapkan</button>
                            </div>
                        </div>
                    @endif
                @endauth
                <nav class="hidden lg:flex items-center gap-2">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-full text-sm bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 border border-gray-200 shadow-sm">Dashboard</a>
                        <a href="{{ route('admin.shipments.index') }}" class="px-4 py-2 rounded-full text-sm bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 border border-gray-200 shadow-sm">Management Barang</a>
                        <a href="{{ route('admin.history.index') }}" class="px-4 py-2 rounded-full text-sm bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 border border-gray-200 shadow-sm">History</a>
                    @endif
                @endauth
                </nav>
                <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <span class="hidden sm:inline text-sm text-gray-600 max-w-[160px] truncate">{{ auth()->user()->name }}</span>
                    @endif
                @endauth
                <!-- Unified three-dots menu at top-left -->
                <div class="absolute left-2 top-2 z-50 sm:hidden" id="header-menu">
                    <button id="btn-header-menu" class="p-2 rounded-lg bg-white/20 backdrop-blur hover:bg-white/30 border border-white/30 transition-colors" aria-label="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="6" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="18" r="1.5"/></svg>
                    </button>
                    <div id="header-dropdown" class="hidden"></div>
                </div>
                @guest
                @endguest
                </div>
            </div>
        </header>

        @auth
            @if(auth()->user()->role === 'admin')
                <main class="min-w-0">
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>
            @else
                {{ $slot ?? '' }}
                @yield('content')
            @endif
        @else
            {{ $slot ?? '' }}
            @yield('content')
        @endauth
    </div>

    <div id="mobile-drawer" class="fixed inset-0 bg-black/30 z-50 hidden" aria-hidden="true">
        <div class="absolute left-0 top-0 h-full w-72 max-w-[90vw] bg-white shadow-xl p-4 overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <div class="font-semibold">Menu</div>
                <button id="btn-close-menu" class="p-2 rounded hover:bg-gray-100" aria-label="Tutup menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Dashboard</a>
                <a href="{{ route('admin.shipments.index') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Management Barang</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.history.index') }}" class="block px-3 py-2 rounded hover:bg-gray-50">History</a>
                    @endif
                @endauth
            </nav>
            <div class="mt-6 border-t pt-4">
                @auth
                    <div class="text-sm text-gray-600 mb-2">{{ auth()->user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full px-3 py-2 bg-red-600 text-white rounded text-sm">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
    <script>
        const drawer = document.getElementById('mobile-drawer');
        const openBtn = document.getElementById('btn-open-menu');
        const closeBtn = document.getElementById('btn-close-menu');
        function openDrawer(){ drawer.classList.remove('hidden'); document.body.style.overflow='hidden'; }
        function closeDrawer(){ drawer.classList.add('hidden'); document.body.style.overflow=''; }
        openBtn && openBtn.addEventListener('click', openDrawer);
        closeBtn && closeBtn.addEventListener('click', closeDrawer);
        drawer && drawer.addEventListener('click', (e)=>{ if(e.target === drawer){ closeDrawer(); } });
        window.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ closeDrawer(); }});

        // Guest menu dropdown
        const guestMenu = document.getElementById('guest-menu');
        const guestBtn = document.getElementById('btn-guest-menu');
        const guestDropdown = document.getElementById('guest-dropdown');
        if (guestBtn && guestDropdown) {
            function toggleGuestMenu() { guestDropdown.classList.toggle('hidden'); }
            function closeGuestMenu() { guestDropdown.classList.add('hidden'); }
            guestBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleGuestMenu(); });
            document.addEventListener('click', (e) => { if (!guestMenu.contains(e.target)) { closeGuestMenu(); } });
            window.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeGuestMenu(); } });
        }

        // Unified header 3-dots dropdown (top-left)
        const headerMenu = document.getElementById('header-menu');
        const btnHeaderMenu = document.getElementById('btn-header-menu');
        const headerDropdown = document.getElementById('header-dropdown');
        const mobileDrawer = document.getElementById('mobile-drawer');
        if (btnHeaderMenu && mobileDrawer) {
            btnHeaderMenu.addEventListener('click', (e)=>{ e.stopPropagation(); openDrawer(); });
        }

        // Admin mobile 3-dots dropdown
        const adminMenu = document.getElementById('admin-menu');
        const btnAdminMenu = document.getElementById('btn-admin-menu');
        const adminDropdown = document.getElementById('admin-dropdown');
        if (btnAdminMenu && adminDropdown && adminMenu) {
            function toggleAdminMenu(){ adminDropdown.classList.toggle('hidden'); }
            function closeAdminMenu(){ adminDropdown.classList.add('hidden'); }
            btnAdminMenu.addEventListener('click', (e)=>{ e.stopPropagation(); toggleAdminMenu(); });
            document.addEventListener('click', (e)=>{ if(!adminMenu.contains(e.target)) closeAdminMenu(); });
            window.addEventListener('keydown', (e)=>{ if(e.key==='Escape') closeAdminMenu(); });
        }

        // Inline background controls
        const btnBgToggle = document.getElementById('btn-bg-toggle');
        const bgInlineBar = document.getElementById('bg-inline-bar');
        const bgInlineControls = document.getElementById('bg-inline-controls');
        const inputBg = document.getElementById('bg-image-url');
        const btnApplyBg = document.getElementById('bg-apply');
        function showControls(){ bgInlineControls && bgInlineControls.classList.remove('hidden'); bgInlineBar && bgInlineBar.classList.add('hidden'); }
        function hideControls(){ bgInlineControls && bgInlineControls.classList.add('hidden'); bgInlineBar && bgInlineBar.classList.remove('hidden'); }
        btnBgToggle && btnBgToggle.addEventListener('click', (e)=>{ e.stopPropagation(); showControls(); });

        function isValidUrl(value) { try { new URL(value); return true; } catch { return false; } }
        function applyBackground(url) {
            if (!url) { document.body.style.backgroundImage = ''; localStorage.removeItem('bg_image_url'); return; }
            document.body.style.backgroundImage = `url("${url}")`;
            document.body.style.backgroundSize = 'cover';
            document.body.style.backgroundPosition = 'center';
            document.body.style.backgroundRepeat = 'no-repeat';
            document.body.style.backgroundAttachment = 'fixed';
            localStorage.setItem('bg_image_url', url);
        }
        if (btnApplyBg && inputBg) {
            btnApplyBg.addEventListener('click', () => {
                const url = (inputBg.value || '').trim();
                if (!url) { applyBackground(''); hideControls(); window.__toast && window.__toast('Background dihapus', 'info'); return; }
                if (!isValidUrl(url)) { window.__toast && window.__toast('URL tidak valid', 'error'); return; }
                const img = new Image(); img.crossOrigin = 'anonymous';
                img.onload = () => { applyBackground(url); hideControls(); window.__toast && window.__toast('Background diterapkan', 'success'); };
                img.onerror = () => { applyBackground(url); hideControls(); window.__toast && window.__toast('Sumber gambar memblokir preview. Background tetap diterapkan.', 'warn'); };
                img.src = url;
            });
        }
        const savedBg = localStorage.getItem('bg_image_url');
        if (savedBg) { applyBackground(savedBg); if (inputBg) inputBg.value = savedBg; }
    </script>
</body>
</html>


