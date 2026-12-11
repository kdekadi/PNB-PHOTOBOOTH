<header class="bg-white border-b border-slate-200/90 sticky top-0 z-30">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#0a1e5e] text-white flex items-center justify-center shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <circle cx="12" cy="13" r="3"/>
                </svg>
            </div>
            <div class="leading-tight">
                <div class="text-sm font-extrabold text-[#0a1e5e] tracking-tight">PNB Photobooth</div>
                <div class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Politeknik Negeri Bali</div>
            </div>
        </a>

        @php
            $isHome = request()->routeIs('home') || request()->routeIs('booth');
            $isGallery = request()->routeIs('gallery');
            $isAbout = request()->routeIs('about');
        @endphp

        <nav class="flex items-center bg-slate-100 p-1 rounded-full border border-slate-200/80 text-xs font-semibold">
            <a
                href="{{ route('home') }}"
                class="px-4 py-1.5 rounded-full transition {{ $isHome ? 'bg-[#0a1e5e] text-white' : 'text-slate-600 hover:text-slate-900' }}"
            >
                Beranda
            </a>
            <a
                href="{{ route('gallery') }}"
                class="px-4 py-1.5 rounded-full transition {{ $isGallery ? 'bg-[#0a1e5e] text-white' : 'text-slate-600 hover:text-slate-900' }}"
            >
                Galeri
            </a>
            <a
                href="{{ route('about') }}"
                class="px-4 py-1.5 rounded-full transition {{ $isAbout ? 'bg-[#0a1e5e] text-white' : 'text-slate-600 hover:text-slate-900' }}"
            >
                Tentang
            </a>
        </nav>
    </div>
</header>