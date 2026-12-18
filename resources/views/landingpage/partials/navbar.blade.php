<header class="bg-white border-b border-slate-200/90 sticky top-0 z-30">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img
                src="{{ asset('images/logo-pnb-photobooth-sm.webp') }}"
                alt="PNB Photobooth"
                width="60"
                height="60"
                decoding="async"
            >
            <div class="leading-tight">
                {{-- <div class="text-sm font-extrabold text-[#0a1e5e] tracking-tight">PNB Photobooth</div> --}}
                {{-- <div class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Politeknik Negeri Bali</div> --}}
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
                Panduan
            </a>
        </nav>
    </div>
</header>