<x-app-layout>
    <!-- HEADER SECTION -->
    <section class="pt-8 bg-slate-50/50 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3" data-aos="fade-up">
            <span class="text-xs sm:text-sm font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-widest block">
                SARANA & PRASARANA
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white tracking-tight">
                Fasilitas Penunjang
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Sarana penunjang kegiatan belajar mengajar yang aman, nyaman, dan modern untuk mendukung potensi siswa
                secara optimal.
            </p>
        </div>
    </section>

    <!-- GRID CARDS FASILITAS -->
    <section class="py-12 sm:py-20 bg-slate-50/50 dark:bg-slate-900/50 min-h-[60vh]" x-data="{
        detailModalOpen: false,
        selectedFacility: null,
        modalSlide: 0,
        openDetail(facility) {
            this.selectedFacility = facility;
            this.modalSlide = 0;
            this.detailModalOpen = true;
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($facilities as $fac)
                    @php
                        // Ambil seluruh koleksi foto fasilitas dari relasi photos
                        $photoUrls = $fac->photos
                            ->map(fn($p) => $p->photos ? Storage::url($p->photos) : null)
                            ->filter()
                            ->values()
                            ->toArray();

                        if (empty($photoUrls)) {
                            $photoUrls = ['https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=800'];
                        }

                        $facilityData = [
                            'name' => $fac->name,
                            'location' => $fac->location ?? 'Lingkungan Sekolah',
                            'description' => strip_tags($fac->description),
                            'photos' => $photoUrls,
                        ];
                    @endphp

                    <article x-data="{
                        activeSlide: 0,
                        slides: @js($photoUrls),
                        touchStartX: 0,
                        next() {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        },
                        prev() {
                            this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
                        },
                        handleTouchStart(e) {
                            this.touchStartX = e.changedTouches[0].screenX;
                        },
                        handleTouchEnd(e) {
                            const diff = this.touchStartX - e.changedTouches[0].screenX;
                            if (Math.abs(diff) > 40) {
                                diff > 0 ? this.next() : this.prev();
                            }
                        }
                    }"
                        class="group flex flex-col bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 dark:hover:shadow-black/40 hover:-translate-y-1 transition-all duration-300 overflow-hidden"
                        data-aos="fade-up">

                        <!-- Area Slider Gambar -->
                        <div @touchstart="handleTouchStart($event)" @touchend="handleTouchEnd($event)"
                            class="relative h-56 sm:h-60 w-full overflow-hidden bg-slate-100 dark:bg-slate-800 select-none">

                            <!-- Track Slide Gambar -->
                            <div class="flex h-full transition-transform duration-500 ease-out"
                                :style="`transform: translateX(-${activeSlide * 100}%)`">
                                <template x-for="(src, idx) in slides" :key="idx">
                                    <div class="w-full h-full shrink-0 relative">
                                        <img :src="src" :alt="`{{ $fac->name }} - Foto ${idx + 1}`"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    </div>
                                </template>
                            </div>

                            <!-- Gradient Overlay Halus di Bawah Gambar -->
                            <div
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/55 via-black/15 to-transparent">
                            </div>

                            <!-- Badge Jumlah Foto (Muncul jika foto > 1) -->
                            <template x-if="slides.length > 1">
                                <div
                                    class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-black/55 backdrop-blur-md text-white text-[11px] font-semibold tracking-wide flex items-center gap-1.5">
                                    <svg class="size-3 text-amber-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="`${activeSlide + 1} / ${slides.length}`"></span>
                                </div>
                            </template>

                            <!-- Tombol Navigasi Prev & Next (Muncul jika foto > 1) -->
                            <template x-if="slides.length > 1">
                                <div>
                                    <button @click.prevent.stop="prev()" type="button" aria-label="Foto sebelumnya"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>

                                    <button @click.prevent.stop="next()" type="button" aria-label="Foto berikutnya"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </template>

                            <!-- Indikator Dots di Bawah Gambar -->
                            <template x-if="slides.length > 1">
                                <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 z-10">
                                    <template x-for="(_, dotIdx) in slides" :key="dotIdx">
                                        <button @click.prevent.stop="activeSlide = dotIdx" type="button"
                                            :aria-label="`Pilih foto ${dotIdx + 1}`"
                                            class="h-1.5 rounded-full transition-all duration-300"
                                            :class="activeSlide === dotIdx ? 'w-5 bg-white' :
                                                'w-1.5 bg-white/50 hover:bg-white/80'">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Konten Teks Fasilitas -->
                        <div class="flex flex-col flex-1 justify-between p-6 space-y-4">
                            <div class="space-y-2 text-left">
                                <div class="flex items-center justify-between gap-2">
                                    <span
                                        class="text-[11px] font-bold uppercase tracking-wider text-[#70282C] dark:text-rose-400">
                                        {{ $fac->location }}
                                    </span>
                                </div>

                                <h3
                                    class="font-extrabold text-lg text-slate-900 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 transition-colors line-clamp-1">
                                    {{ $fac->name }}
                                </h3>

                                <p
                                    class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed line-clamp-3">
                                    {{ strip_tags($fac->description) }}
                                </p>
                            </div>

                            <!-- Footer Card -->
                            <div
                                class="pt-3 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                                <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500">
                                    {{ count($photoUrls) }} Dokumentasi Foto
                                </span>
                                <button type="button" @click="openDetail(@js($facilityData))"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#70282C] dark:text-rose-400 hover:underline focus:outline-none">
                                    <span>Detail</span>
                                    <svg class="size-3.5 transition-transform group-hover:translate-x-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </article>
                @empty
                    <div
                        class="col-span-full py-12 text-center bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-500 text-xs sm:text-sm">
                        Belum ada fasilitas unggulan dipublikasikan.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($facilities->hasPages())
                <div class="pt-4">
                    {{ $facilities->links() }}
                </div>
            @endif

        </div>

        <!-- MODAL DETAIL FASILITAS -->
        <div x-show="detailModalOpen" x-transition.opacity @keydown.escape.window="detailModalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
            <div @click.away="detailModalOpen = false"
                class="bg-white dark:bg-slate-800 rounded-3xl max-w-xl w-full max-h-[90vh] flex flex-col border border-slate-100 dark:border-slate-700 shadow-2xl overflow-hidden">

                <!-- Header Modal -->
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 shrink-0">
                    <div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider text-[#70282C] dark:text-rose-400 block"
                            x-text="selectedFacility?.location"></span>
                        <h3 class="font-black text-slate-900 dark:text-white text-base sm:text-lg"
                            x-text="selectedFacility?.name"></h3>
                    </div>
                    <button @click="detailModalOpen = false" type="button" aria-label="Tutup modal"
                        class="size-8 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300 hover:bg-[#70282C] hover:text-white flex items-center justify-center transition focus:outline-none">
                        ✕
                    </button>
                </div>

                <!-- Body Modal (Scrollable jika deskripsi sangat panjang) -->
                <template x-if="selectedFacility">
                    <div class="p-6 space-y-5 overflow-y-auto text-xs sm:text-sm">

                        <!-- Frame Slider Gambar di Dalam Modal -->
                        <div
                            class="relative h-56 sm:h-64 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 select-none">
                            <img :src="selectedFacility.photos[modalSlide]" :alt="selectedFacility.name"
                                class="w-full h-full object-cover">

                            <!-- Navigasi Foto Modal jika foto > 1 -->
                            <template x-if="selectedFacility.photos.length > 1">
                                <div>
                                    <button
                                        @click="modalSlide = (modalSlide - 1 + selectedFacility.photos.length) % selectedFacility.photos.length"
                                        type="button"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white shadow-md flex items-center justify-center transition">
                                        <svg class="size-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>
                                    <button @click="modalSlide = (modalSlide + 1) % selectedFacility.photos.length"
                                        type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white shadow-md flex items-center justify-center transition">
                                        <svg class="size-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                    <div
                                        class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold">
                                        <span x-text="`${modalSlide + 1} / ${selectedFacility.photos.length}`"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Info Lokasi & Jumlah Foto -->
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-[#F4EBE8] dark:bg-slate-700/50 p-3 rounded-2xl">
                                <span class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400">Lokasi
                                    / Area</span>
                                <span class="font-bold text-[#70282C] dark:text-rose-400"
                                    x-text="selectedFacility.location"></span>
                            </div>
                            <div
                                class="bg-slate-50 dark:bg-slate-900 p-3 rounded-2xl border border-slate-100 dark:border-slate-700">
                                <span
                                    class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400">Dokumentasi</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200"
                                    x-text="`${selectedFacility.photos.length} Foto Tersedia`"></span>
                            </div>
                        </div>

                        <!-- Deskripsi Lengkap (Tanpa Terpotong) -->
                        <div>
                            <span
                                class="text-slate-400 dark:text-slate-500 block text-[11px] font-semibold uppercase tracking-wider mb-1.5">
                                Deskripsi Lengkap
                            </span>
                            <p class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line text-justify"
                                x-text="selectedFacility.description"></p>
                        </div>
                    </div>
                </template>

                <!-- Footer Modal -->
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700 flex justify-end shrink-0">
                    <button @click="detailModalOpen = false" type="button"
                        class="px-5 py-2.5 rounded-xl bg-[#70282C] hover:bg-[#5a1f22] text-white font-bold text-xs transition focus:outline-none">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </section>

</x-app-layout>
