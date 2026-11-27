<x-app-layout>

    <!-- HEADER SECTION -->
    <section class="pt-8 pb-0 sm:pt-12 bg-slate-50/50 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3" data-aos="fade-up">
            <span class="text-xs sm:text-sm font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-widest block">
                AKTIVITAS SEKOLAH
            </span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white tracking-tight">
                Kegiatan SDN Gedong 12
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Rangkaian agenda, peringatan hari besar, upacara, karya wisata, serta berbagai aktivitas edukatif warga
                sekolah.
            </p>
        </div>
    </section>

    <!-- GRID CARDS EKSTRAKURIKULER (Persis Gambar Rujukan) -->
    <section class="py-12 sm:py-20 bg-slate-50/50 dark:bg-slate-900/50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-10">
                @forelse ($events as $event)
                    @php
                        $galleryImages = [];

                        if (isset($event->photos) && $event->photos->isNotEmpty()) {
                            foreach ($event->photos as $p) {
                                $path = $p->photos;
                                if ($path) {
                                    $galleryImages[] = Storage::url($path);
                                }
                            }
                        }

                        if (empty($galleryImages)) {
                            $singleFoto = $event->photos ?? ($event->foto ?? $event->image);
                            if ($singleFoto && is_string($singleFoto)) {
                                $galleryImages[] = Storage::url($singleFoto);
                            }
                        }

                        if (empty($galleryImages)) {
                            $galleryImages = [
                                'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800',
                                'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=800',
                            ];
                        }
                    @endphp

                    <!-- Card Acara Sekolah -->
                    <article data-event-card x-data="{
                        cardSlide: 0,
                        expanded: false,
                        imgs: @js($galleryImages),
                        nextImg() { if (this.imgs.length) this.cardSlide = (this.cardSlide + 1) % this.imgs.length },
                        prevImg() { if (this.imgs.length) this.cardSlide = (this.cardSlide - 1 + this.imgs.length) % this.imgs.length }
                    }" x-init="if (imgs.length > 1) setInterval(() => nextImg(), 5000)"
                        style="flex: 0 0 auto; width: clamp(290px, 82vw, 384px);"
                        class="snap-start group flex flex-col bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 dark:hover:shadow-black/40 transition-all duration-300 overflow-hidden"
                        data-aos="fade-up">

                        <!-- Area Slider Gambar -->
                        <div
                            class="relative h-56 sm:h-60 w-full overflow-hidden bg-slate-100 dark:bg-slate-800 select-none">
                            <template x-for="(img, idx) in imgs" :key="idx">
                                <img :src="img" :alt="`{{ $event->name }} - Foto ${idx + 1}`"
                                    x-on:error="$event.target.src = 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800'"
                                    x-show="cardSlide === idx" x-transition:enter="transition ease-out duration-700"
                                    x-transition:enter-start="opacity-0 scale-105"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-500"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </template>

                            <!-- Gradient Overlay Halus di Bawah Gambar -->
                            <div
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/55 via-black/15 to-transparent">
                            </div>

                            <!-- Badge Jumlah Foto (Muncul jika foto > 1) -->
                            <template x-if="imgs.length > 1">
                                <div
                                    class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-black/55 backdrop-blur-md text-white text-[11px] font-semibold tracking-wide flex items-center gap-1.5 z-10">
                                    <svg class="size-3 text-amber-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="`${cardSlide + 1} / ${imgs.length}`"></span>
                                </div>
                            </template>

                            <!-- Tombol Navigasi Prev & Next Foto (Muncul jika foto > 1) -->
                            <template x-if="imgs.length > 1">
                                <div>
                                    <button @click.prevent.stop="prevImg()" type="button" aria-label="Foto sebelumnya"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none z-10">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>

                                    <button @click.prevent.stop="nextImg()" type="button" aria-label="Foto berikutnya"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none z-10">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </template>

                            <!-- Indikator Dots Foto di Bawah Gambar -->
                            <template x-if="imgs.length > 1">
                                <div class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 z-10">
                                    <template x-for="(_, dotIdx) in imgs" :key="dotIdx">
                                        <button @click.prevent.stop="cardSlide = dotIdx" type="button"
                                            :aria-label="`Pilih foto ${dotIdx + 1}`"
                                            class="h-1.5 rounded-full transition-all duration-300 focus:outline-none"
                                            :class="cardSlide === dotIdx ? 'w-5 bg-white' :
                                                'w-1.5 bg-white/50 hover:bg-white/80'">
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Konten Teks & Dropdown Deskripsi Acara -->
                        <div class="flex flex-col flex-1 p-6 space-y-3 text-left">
                            <!-- Badge Tanggal / Jadwal Acara -->
                            <div
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-[#70282C] dark:text-rose-400 text-[11px] font-bold w-fit">
                                <svg class="size-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="line-clamp-1">{{ $event->schedule ?? 'Jadwal belum diatur' }}</span>
                            </div>

                            <!-- Judul Acara -->
                            <h3
                                class="font-extrabold text-lg text-slate-900 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 transition-colors line-clamp-1">
                                {{ $event->name }}
                            </h3>

                            <!-- Deskripsi Acara (Expandable) -->
                            <div class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                <p :class="expanded ? '' : 'line-clamp-3'" class="transition-all duration-300">
                                    {{ strip_tags($event->description) }}
                                </p>
                            </div>

                            <!-- Footer Card: Tombol Dropdown Deskripsi & Link Detail -->
                            <div
                                class="pt-3 mt-1 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-2">
                                @if (strlen(strip_tags($event->description ?? '')) > 100)
                                    <button @click="expanded = !expanded" type="button"
                                        class="inline-flex items-center gap-1 text-xs font-bold text-[#70282C] dark:text-rose-400 hover:underline focus:outline-none">
                                        <span x-text="expanded ? 'Sembunyikan' : 'Selengkapnya'"></span>
                                        <svg class="size-3.5 transition-transform duration-300"
                                            :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                @else
                                    <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500">
                                        {{ count($galleryImages) }} Dokumentasi Foto
                                    </span>
                                @endif
                            </div>
                        </div>

                    </article>
                @empty
                    <div
                        class="w-full py-12 text-center bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-500 text-xs sm:text-sm">
                        Belum ada acara sekolah dipublikasikan.
                    </div>
                @endforelse
            </div>

        </div>
    </section>

</x-app-layout>
