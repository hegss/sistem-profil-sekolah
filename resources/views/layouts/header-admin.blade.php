<!-- Header Container -->
<header x-data="{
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
}" x-init="if (darkMode) document.documentElement.classList.add('dark')"
    class="sticky top-0 w-full bg-white/80 dark:bg-gray-800/80 backdrop-blur-md flex justify-between items-center px-8 py-3.5 shadow-sm border-b border-gray-100 dark:border-gray-700/60 z-30 transition-all">

    <!-- Sapaan Admin (Menggantikan Form Search Global) -->
    <div class="flex items-center gap-2">
        <span class="text-sm sm:text-base font-medium text-gray-600 dark:text-gray-300">
            Halo, <span class="font-bold text-gray-900 dark:text-white">{{ Auth::user()->name }}</span>
        </span>
    </div>

    <!-- Area Kanan Header (Dark Mode Toggle & Notifications) -->
    <div class="flex items-center gap-2.5">

        <!-- 2. Notification Dropdown (Alpine.js State) -->
        <div x-data="{ openNotif: false }" class="relative">

            <!-- Notification Trigger Button -->
            <button @click="openNotif = !openNotif" type="button"
                class="relative p-2 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/60 transition duration-200 focus:outline-none"
                :class="openNotif ? 'bg-gray-100 dark:bg-gray-700/60 text-red-900 dark:text-red-400' : ''">

                <x-notif-icon class="size-5" />

                <!-- Red Badge Indicator (Hanya tampil jika ada pesan masuk baru) -->
                @if (($unreadComplaintsCount ?? 0) > 0)
                    <span class="absolute top-2 right-2 flex size-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full size-2 bg-red-900"></span>
                    </span>
                @endif
            </button>

            <!-- Notification Dropdown Menu -->
            <div x-show="openNotif" @click.away="openNotif = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                class="absolute right-0 mt-3 w-80 bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden z-50"
                style="display: none" x-cloak>

                <!-- Dropdown Header -->
                <div
                    class="px-4 py-3 border-b border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                    <h3 class="text-xs font-bold text-gray-800 dark:text-white">Pesan Masuk</h3>
                    <span
                        class="px-2 py-0.5 text-[10px] font-semibold text-red-900 dark:text-red-400 bg-amber-50 dark:bg-amber-950/60 rounded-full">
                        {{ $unreadComplaintsCount ?? 0 }} Baru
                    </span>
                </div>

                <!-- Dropdown List -->
                <div class="max-h-64 overflow-y-auto custom-scrollbar divide-y divide-gray-50 dark:divide-gray-700/40">
                    @forelse($unreadComplaints ?? [] as $item)
                        <a href="{{ route('complaints.index') }}"
                            class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/40 transition">
                            <div
                                class="size-8 rounded-full bg-amber-100 dark:bg-amber-950/60 text-red-900 dark:text-red-400 flex items-center justify-center shrink-0">
                                <x-mail-icon class="size-4" />
                            </div>
                            <div class="flex flex-col flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate">
                                        {{ $item->sender_name ?? 'Warga Sekolah' }}
                                    </span>
                                    <span class="text-xs text-gray-400 shrink-0">
                                        {{ $item->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <span class="text-[10px] text-gray-400 truncate">
                                    {{ $item->message }}
                                </span>
                            </div>
                        </a>
                    @empty
                        <div class="px-4 py-6 text-center text-[11px] text-gray-400">
                            Belum ada pesan komplain masuk baru.
                        </div>
                    @endforelse
                </div>

                <!-- Dropdown Footer -->
                <a href="{{ route('complaints.index') }}"
                    class="block text-center py-2.5 text-[11px] font-semibold text-red-900 dark:text-red-400 hover:bg-gray-50 dark:hover:bg-gray-700/40 border-t border-gray-100 dark:border-gray-700/60 transition">
                    Lihat Semua Pesan
                </a>
            </div>
        </div>

        <!-- Divider Line -->
        <div class="h-5 w-px bg-gray-200 dark:bg-gray-700"></div>

        <!-- 1. Tombol Toggle Dark / Light Mode -->
        <button @click="toggleTheme()" type="button" :title="darkMode ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'"
            :aria-label="darkMode ? 'Ubah ke Mode Terang' : 'Ubah ke Mode Gelap'"
            class="p-2 rounded-xl text-gray-600 dark:text-amber-300 hover:bg-gray-100 dark:hover:bg-gray-700/60 transition duration-200 focus:outline-none">
            <!-- Ikon Matahari (Tampil saat Dark Mode aktif) -->
            <svg x-show="darkMode" x-cloak class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <!-- Ikon Bulan (Tampil saat Light Mode aktif) -->
            <svg x-show="!darkMode" class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>

    </div>
</header>
