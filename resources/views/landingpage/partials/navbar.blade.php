<header id="main-navbar" class="sticky top-0 z-30 border-b border-slate-100 bg-white/95 backdrop-blur-sm">
    <div class="mx-auto flex h-auto min-h-[72px] max-w-[1440px] flex-wrap items-center justify-between gap-x-3 gap-y-1 px-4 py-2 sm:min-h-[84px] sm:flex-nowrap sm:px-8 lg:px-12">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5" aria-label="PNB Photobooth, beranda">
            <img src="{{ asset('images/logo-pnb-photobooth.png') }}" alt="Logo PNB Photobooth" class="h-14 w-14 shrink-0 object-contain sm:h-[72px] sm:w-[72px]">
        </a>

        @php
            $isHome = request()->routeIs('home') || request()->routeIs('booth');
            $isGallery = request()->routeIs('gallery');
            $isAbout = request()->routeIs('about');
            $navLinkClass = 'relative whitespace-nowrap px-1 py-2 text-[11px] font-semibold transition sm:px-2 sm:text-base';
            $navActiveClass = 'text-[#9b791d] after:absolute after:inset-x-0 after:-bottom-1 after:h-[2px] after:bg-[#d2af36]';
            $navInactiveClass = 'text-slate-600 hover:text-[#071f57]';
        @endphp

        <nav aria-label="Navigasi utama" class="flex shrink-0 items-center gap-2 min-[380px]:gap-3 sm:gap-6 lg:gap-8 max-[359px]:w-full max-[359px]:justify-end">
            <a href="{{ route('home') }}" @class([$navLinkClass, $isHome ? $navActiveClass : $navInactiveClass]) @if ($isHome) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('gallery') }}" @class([$navLinkClass, $isGallery ? $navActiveClass : $navInactiveClass]) @if ($isGallery) aria-current="page" @endif>Galeri</a>
            <a href="{{ route('about') }}" @class([$navLinkClass, $isAbout ? $navActiveClass : $navInactiveClass]) @if ($isAbout) aria-current="page" @endif>Panduan</a>
        </nav>
    </div>
</header>
