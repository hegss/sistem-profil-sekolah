@php
    $isHome = request()->routeIs('home') || request()->is('/');
@endphp

<!-- FLOATING NAVBAR WITH SCROLL DETECTION & DARK MODE TOGGLE -->
<header class="fixed top-4 left-0 right-0 w-full max-w-full z-50 px-3 sm:px-6 lg:px-8 box-border" x-data="{
    scrolled: false,
    mobileMenuOpen: false,
    isHome: {{ $isHome ? 'true' : 'false' }},
    darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
    toggleTheme() {
        this.darkMode = !this.darkMode;
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }
}"
    @scroll.window="scrolled = (window.pageYOffset > 20)" x-init="scrolled = (window.pageYOffset > 20);
    if (darkMode) document.documentElement.classList.add('dark');">

    <div class="w-full max-w-7xl mx-auto rounded-2xl sm:rounded-3xl transition-all duration-300"
        :class="scrolled
            ?
            'bg-white/95 dark:bg-slate-900/95 backdrop-blur-md shadow-lg border border-slate-100/80 dark:border-slate-800' :
            'bg-transparent border border-transparent shadow-none'">

        <div class="px-4 sm:px-7 h-16 sm:h-20 flex items-center justify-between gap-4">

            <!-- Logo & Title Sekolah (Sisi Kiri) -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <x-application-logo
                    class="size-10 sm:size-11 object-contain group-hover:scale-105 transition-transform" />
                <div>
                    <span class="block font-bold text-base sm:text-lg transition-colors duration-300 leading-tight"
                        :class="(isHome && !scrolled) ? 'text-white drop-shadow-md' : (scrolled ?
                            'text-slate-900 dark:text-white' : 'text-slate-900 dark:text-white drop-shadow-sm')">
                        SDN Gedong 12 Pagi
                    </span>
                    <span class="block text-[10px] sm:text-xs transition-colors duration-300"
                        :class="(isHome && !scrolled) ? 'text-slate-100 drop-shadow' : (scrolled ?
                            'text-slate-500 dark:text-slate-400' : 'text-slate-600 dark:text-slate-300')">
                        Pasar Rebo, Jakarta Timur
                    </span>
                </div>
            </a>

            <!-- Desktop Menu (Sisi Kanan) -->
            <nav class="hidden lg:flex items-center gap-6 xl:gap-8 text-xs sm:text-sm font-medium transition-colors duration-300"
                :class="(isHome && !scrolled) ? 'text-white' : (scrolled ? 'text-slate-700 dark:text-slate-200' :
                    'text-slate-800 dark:text-slate-100')">

                <!-- 1. Beranda -->
                <a href="{{ route('home') }}"
                    :class="(isHome && !scrolled) ?
                    '{{ request()->routeIs('home') ? 'text-white font-black underline underline-offset-4 decoration-rose-300' : 'hover:text-rose-200' }}' :
                    '{{ request()->routeIs('home') ? 'text-rose-900 dark:text-rose-400 font-bold' : 'hover:text-rose-900 dark:hover:text-rose-400' }}'"
                    class="transition">
                    Beranda
                </a>

                <!-- 2. Dropdown Profil -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        :class="(isHome && !scrolled) ?
                        '{{ request()->routeIs('school-profile', 'facilities') ? 'text-white font-black underline underline-offset-4 decoration-rose-300' : 'hover:text-rose-200' }}' :
                        '{{ request()->routeIs('school-profile', 'facilities') ? 'text-rose-900 dark:text-rose-400 font-bold' : 'hover:text-rose-900 dark:hover:text-rose-400' }}'"
                        class="flex items-center gap-1 transition py-2 focus:outline-none">
                        <span>Profil</span>
                        <svg class="size-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" x-cloak
                        class="absolute top-full left-0 w-52 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-50 text-slate-900 dark:text-white">
                        <a href="{{ route('school-profile') }}"
                            class="block px-4 py-2 {{ request()->routeIs('school-profile') ? 'bg-slate-50 dark:bg-slate-700/50 text-rose-900 dark:text-rose-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-900 dark:text-white hover:text-rose-900 hover:dark:text-rose-400' }} text-xs">
                            Profil Sekolah</a>
                        <a href="{{ route('facilities') }}"
                            class="block px-4 py-2 {{ request()->routeIs('facilities') ? 'bg-slate-50 dark:bg-slate-700/50 text-rose-900 dark:text-rose-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-900 dark:text-white hover:text-rose-900 hover:dark:text-rose-400' }} text-xs">
                            Fasilitas</a>
                    </div>
                </div>

                <!-- 3. Dropdown Kegiatan -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        :class="(isHome && !scrolled) ?
                        '{{ request()->routeIs('extracurriculars', 'events') ? 'text-white font-black underline underline-offset-4 decoration-rose-300' : 'hover:text-rose-200' }}' :
                        '{{ request()->routeIs('extracurriculars', 'events') ? 'text-rose-900 dark:text-rose-400 font-bold' : 'hover:text-rose-900 dark:hover:text-rose-400' }}'"
                        class="flex items-center gap-1 transition py-2 focus:outline-none">
                        <span>Kegiatan</span>
                        <svg class="size-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" x-cloak
                        class="absolute top-full left-0 w-52 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-50 text-slate-900 dark:text-white">
                        <a href="{{ route('extracurriculars') }}"
                            class="block px-4 py-2 {{ request()->routeIs('extracurriculars') ? 'bg-slate-50 dark:bg-slate-700/50 text-rose-900 dark:text-rose-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-900 dark:text-white hover:text-rose-900 hover:dark:text-rose-400' }} text-xs">Ekstrakurikuler</a>
                        <a href="{{ route('events') }}"
                            class="block px-4 py-2 {{ request()->routeIs('events') ? 'bg-slate-50 dark:bg-slate-700/50 text-rose-900 dark:text-rose-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-900 dark:text-white hover:text-rose-900 hover:dark:text-rose-400' }} text-xs">Kegiatan
                            Sekolah</a>
                    </div>
                </div>

                <!-- 4. Dropdown Informasi -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button
                        :class="(isHome && !scrolled) ?
                        '{{ request()->routeIs('academic-infos.*', 'home-news.*') ? 'text-white font-black underline underline-offset-4 decoration-rose-300' : 'hover:text-rose-200' }}' :
                        '{{ request()->routeIs('academic-infos.*', 'home-news.*') ? 'text-rose-900 dark:text-rose-400 font-bold' : 'hover:text-rose-900 dark:hover:text-rose-400' }}'"
                        class="flex items-center gap-1 transition py-2 focus:outline-none">
                        <span>Informasi</span>
                        <svg class="size-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" x-cloak
                        class="absolute top-full left-0 w-52 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-50 text-slate-900 dark:text-white">
                        <a href="{{ route('academic-infos.home') }}"
                            class="block px-4 py-2 {{ request()->routeIs('academic-infos.*') ? 'bg-slate-50 dark:bg-slate-700/50 text-rose-900 dark:text-rose-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-900 dark:text-white hover:text-rose-900 hover:dark:text-rose-400' }} text-xs">
                            Informasi Akademik</a>
                        <a href="{{ route('home-news.index') }}"
                            class="block px-4 py-2 {{ request()->routeIs('home-news.*') ? 'bg-slate-50 dark:bg-slate-700/50 text-rose-900 dark:text-rose-400 font-bold' : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-900 dark:text-white hover:text-rose-900 hover:dark:text-rose-400' }} text-xs">
                            Berita & Pengumuman</a>
                    </div>
                </div>

                <!-- 5. Kontak -->
                <a href="{{ route('faqs') }}"
                    :class="(isHome && !scrolled) ?
                    '{{ request()->routeIs('faqs') ? 'text-white font-black underline underline-offset-4 decoration-rose-300' : 'hover:text-rose-200' }}' :
                    '{{ request()->routeIs('faqs') ? 'text-rose-900 dark:text-rose-400 font-bold' : 'hover:text-rose-900 dark:hover:text-rose-400' }}'"
                    class="transition">
                    Kontak
                </a>

                <!-- 6. Tombol Toggle Dark / Light Mode (Desktop) -->
                <button @click="toggleTheme()" type="button"
                    :title="darkMode ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'"
                    :aria-label="darkMode ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'"
                    :class="(isHome && !scrolled) ?
                    'text-white bg-white/15 hover:bg-white/25 border-white/25' :
                    'text-slate-700 dark:text-amber-300 bg-slate-100/80 dark:bg-slate-800 hover:bg-slate-200/80 dark:hover:bg-slate-700 border-slate-200/70 dark:border-slate-700'"
                    class="p-2 rounded-xl border transition-all duration-300 focus:outline-none">
                    <!-- Ikon Matahari (Tampil saat Dark Mode aktif) -->
                    <svg x-show="darkMode" x-cloak class="size-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <!-- Ikon Bulan (Tampil saat Light Mode aktif) -->
                    <svg x-show="!darkMode" class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

            </nav>

            <!-- Mobile Action Buttons (Dark Mode Toggle + Hamburger) -->
            <div class="flex items-center gap-2 lg:hidden">
                <!-- Tombol Toggle Dark / Light Mode (Mobile) -->
                <button @click="toggleTheme()" type="button"
                    :aria-label="darkMode ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'"
                    :class="(isHome && !scrolled) ?
                    'text-white bg-white/15 hover:bg-white/25' :
                    'text-slate-700 dark:text-amber-300 bg-slate-100/70 dark:bg-slate-800/80 hover:bg-slate-200/70 dark:hover:bg-slate-700'"
                    class="p-2 rounded-xl focus:outline-none transition-colors duration-300">
                    <svg x-show="darkMode" x-cloak class="size-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!darkMode" class="size-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    :class="(isHome && !scrolled) ? 'text-white hover:bg-white/20' :
                    'text-slate-700 dark:text-slate-200 hover:bg-slate-100/50 dark:hover:bg-slate-800/50'"
                    class="p-2 rounded-xl focus:outline-none transition-colors duration-300">
                    <svg x-show="!mobileMenuOpen" class="size-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="size-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>

        <!-- Mobile Menu Drawer (Dilengkapi background solid saat menu dibuka) -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4" @click.away="mobileMenuOpen = false"
            class="lg:hidden px-5 pb-6 pt-2 border-t border-slate-100 dark:border-slate-800 space-y-2 text-xs font-medium bg-white/95 dark:bg-slate-900/95 rounded-b-2xl text-slate-800 dark:text-slate-100 shadow-xl"
            x-cloak>

            <a href="{{ route('home') }}" @click="mobileMenuOpen = false"
                class="block px-3 py-2 rounded-xl {{ request()->routeIs('home') ? 'text-rose-900 dark:text-rose-400 font-bold bg-rose-50 dark:bg-slate-800' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                Beranda
            </a>

            <!-- Mobile Accordion Profil -->
            <div x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full px-3 py-2 rounded-xl {{ request()->routeIs('school-profile', 'facilities') ? 'text-rose-900 dark:text-rose-400 font-bold bg-rose-50 dark:bg-slate-800' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                    <span>Profil</span>
                    <svg class="size-3.5 transition-transform"
                        :class="open ? 'rotate-180 text-rose-900 dark:text-rose-400' : ''" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" class="pl-6 pt-1 space-y-1" x-cloak>
                    <a href="{{ route('school-profile') }}" @click="mobileMenuOpen = false"
                        class="block py-1.5 text-slate-500 dark:text-slate-400 hover:text-rose-900 dark:hover:text-rose-400">
                        Profil Sekolah
                    </a>
                    <a href="{{ route('facilities') }}" @click="mobileMenuOpen = false"
                        class="block py-1.5 text-slate-500 dark:text-slate-400 hover:text-rose-900 dark:hover:text-rose-400">
                        Fasilitas
                    </a>
                </div>
            </div>

            <!-- Mobile Accordion Kegiatan -->
            <div x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full px-3 py-2 rounded-xl {{ request()->routeIs('extracurriculars', 'events') ? 'text-rose-900 dark:text-rose-400 font-bold bg-rose-50 dark:bg-slate-800' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                    <span>Kegiatan</span>
                    <svg class="size-3.5 transition-transform"
                        :class="open ? 'rotate-180 text-rose-900 dark:text-rose-400' : ''" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" class="pl-6 pt-1 space-y-1" x-cloak>
                    <a href="{{ route('extracurriculars') }}" @click="mobileMenuOpen = false"
                        class="block py-1.5 text-slate-500 dark:text-slate-400 hover:text-rose-900 dark:hover:text-rose-400">
                        Ekstrakurikuler
                    </a>
                    <a href="{{ route('events') }}" @click="mobileMenuOpen = false"
                        class="block py-1.5 text-slate-500 dark:text-slate-400 hover:text-rose-900 dark:hover:text-rose-400">
                        Kegiatan Sekolah
                    </a>
                </div>
            </div>

            <!-- Mobile Accordion Informasi -->
            <div x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full px-3 py-2 rounded-xl {{ request()->routeIs('academic-infos.*', 'home-news.*') ? 'text-rose-900 dark:text-rose-400 font-bold bg-rose-50 dark:bg-slate-800' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                    <span>Informasi</span>
                    <svg class="size-3.5 transition-transform"
                        :class="open ? 'rotate-180 text-rose-900 dark:text-rose-400' : ''" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" class="pl-6 pt-1 space-y-1" x-cloak>
                    <a href="{{ route('academic-infos.home') }}" @click="mobileMenuOpen = false"
                        class="block py-1.5 text-slate-500 dark:text-slate-400 hover:text-rose-900 dark:hover:text-rose-400">
                        Informasi Akademik</a>
                    <a href="{{ route('home-news.index') }}" @click="mobileMenuOpen = false"
                        class="block py-1.5 text-slate-500 dark:text-slate-400 hover:text-rose-900 dark:hover:text-rose-400">
                        Berita & Pengumuman</a>
                </div>
            </div>

            <a href="{{ route('faqs') }}" @click="mobileMenuOpen = false"
                class="block px-3 py-2 rounded-xl {{ request()->routeIs('faqs') ? 'text-rose-900 dark:text-rose-400 font-bold bg-rose-50 dark:bg-slate-800' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                Kontak</a>
        </div>
    </div>
</header>
