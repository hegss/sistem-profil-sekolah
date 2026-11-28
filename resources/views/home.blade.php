<x-app-layout>
    <!-- 1. HERO SECTION JUMBOTRON FULL SCREEN -->
    <section class="relative h-screen w-full overflow-hidden bg-slate-900 -mt-20 sm:-mt-24" x-data="{
        activeSlide: 0,
        images: {{ json_encode($heroImages) }},
        next() { if (this.images.length) this.activeSlide = (this.activeSlide + 1) % this.images.length },
        prev() { if (this.images.length) this.activeSlide = (this.activeSlide - 1 + this.images.length) % this.images.length }
    }"
        x-init="if (images.length > 1) setInterval(() => next(), 5000)">

        <!-- Background Slider / Carousel dengan Animasi Out Halus -->
        <template x-for="(img, idx) in images" :key="idx">
            <div x-show="activeSlide === idx" x-transition:enter="transition ease-out duration-1000"
                x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-1000" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95" class="absolute inset-0 z-0">

                <!-- Image Background Full Screen -->
                <img :src="img" class="w-full h-full object-cover">

                <!-- Dark Overlay / Gradient halus agar teks mudah dibaca -->
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-900/60 to-slate-900/40"></div>
            </div>
        </template>

        <!-- Konten Jumbotron di Tengah Layar -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
            <div class="max-w-2xl space-y-5 sm:space-y-6 pt-12" data-aos="fade-up">

                <!-- Tagline Badge -->
                <span
                    class="inline-block px-4 py-1.5 rounded-full bg-rose-500/20 border border-rose-400/30 text-rose-200 text-xs font-bold tracking-wide backdrop-blur-md">
                    Selamat Datang di
                </span>

                <!-- Main Title Large -->
                <h1
                    class="text-3xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-none drop-shadow-md">
                    {{ $activeBanner->title }}
                </h1>

                <!-- Subtitle -->
                <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-rose-300 drop-shadow">
                    {{ $activeBanner->subtitle }}
                </h2>

                <!-- Deskripsi Singkat -->
                <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-xl drop-shadow-sm">
                    {{ $activeBanner->description }}
                </p>

                <!-- CTA Buttons -->
                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="https://maps.app.goo.gl/RVzCvKkakxYBitde9" target="_blank"
                        class="inline-flex flex-col justify-center px-6 py-3.5 rounded-2xl bg-[#70282C] hover:bg-[#581f23] text-white shadow-xl shadow-rose-900/40 transition-all duration-300 transform hover:-translate-y-0.5 group">
                        <span class="text-xs sm:text-sm font-bold tracking-wide">Lihat Lokasi</span>
                    </a>

                    <a href="{{ route('school-profile') }}"
                        class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/20 backdrop-blur-md transition-all duration-300">
                        Jelajahi Profil
                    </a>
                </div>

            </div>
        </div>

        <!-- Indicator Dots Slider (Bottom Center) -->
        <template x-if="images.length > 1">
            <div class="absolute bottom-8 inset-x-0 z-20 flex justify-center items-center gap-2">
                <button @click="prev()" class="text-white/70 hover:text-white transition p-1">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <div class="flex items-center gap-2 px-2">
                    <template x-for="(img, idx) in images" :key="idx">
                        <button @click="activeSlide = idx" class="h-2 rounded-full transition-all duration-500"
                            :class="activeSlide === idx ? 'w-8 bg-rose-500' : 'w-2 bg-white/40 hover:bg-white/70'"></button>
                    </template>
                </div>

                <button @click="next()" class="text-white/70 hover:text-white transition p-1">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </template>

        <!-- Scroll Down Indicator Arrow -->
        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 text-white/50 animate-bounce">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7-7-7" />
            </svg>
        </div>

    </section>

    <!-- 2. RINGKASAN JUMLAH DATA STATISTIK (Tambahan Konten) -->
    <section class="py-10 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6" data-aos="zoom-in">

                <!-- Card Siswa -->
                <div
                    class="p-6 rounded-3xl bg-[#F4EBE8] dark:bg-slate-800/80 border border-rose-100/50 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Siswa
                            Aktif</span>
                        <span
                            class="text-3xl font-black text-[#70282C] dark:text-rose-400 mt-1 block">{{ number_format($totalStudents) }}</span>
                    </div>
                    <div class="size-12 rounded-2xl bg-[#70282C] text-white flex items-center justify-center shadow-md">
                        <x-students-icon class="size-6" />
                    </div>
                </div>

                <!-- Card Guru -->
                <div
                    class="p-6 rounded-3xl bg-[#F4EBE8] dark:bg-slate-800/80 border border-rose-100/50 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Guru &
                            Staff</span>
                        <span
                            class="text-3xl font-black text-[#70282C] dark:text-rose-400 mt-1 block">{{ $totalTeachers }}</span>
                    </div>
                    <div class="size-12 rounded-2xl bg-[#70282C] text-white flex items-center justify-center shadow-md">
                        <x-teachers-icon class="size-6" />
                    </div>
                </div>

                <!-- Card Ekskul -->
                <div
                    class="p-6 rounded-3xl bg-[#F4EBE8] dark:bg-slate-800/80 border border-rose-100/50 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <span
                            class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Ekstrakurikuler</span>
                        <span
                            class="text-3xl font-black text-[#70282C] dark:text-rose-400 mt-1 block">{{ $totalEkskul }}</span>
                    </div>
                    <div class="size-12 rounded-2xl bg-[#70282C] text-white flex items-center justify-center shadow-md">
                        <x-activities-icon class="size-6" />
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. SAMBUTAN KEPALA SEKOLAH (Persis seperti Gambar 2) -->
    <section id="profil" class="py-12 sm:py-18 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- Foto Kepala Sekolah (Sisi Kiri dengan Frame Rounded) -->
                <div class="lg:col-span-5 text-center" data-aos="fade-right">
                    <div
                        class="relative bg-[#F4EBE8] dark:bg-slate-800 p-3 sm:p-4 rounded-[2.5rem] shadow-sm border border-rose-100/60 dark:border-slate-700/60 inline-block w-full">
                        <div class="h-[350px] sm:h-[420px] rounded-3xl overflow-hidden bg-slate-200">
                            @if ($activeGreeting && isset($activeGreeting->teacher->photo) && $activeGreeting->teacher->photo)
                                <img src="{{ Storage::url($activeGreeting->teacher->photo) }}"
                                    class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800"
                                    class="w-full h-full object-cover">
                            @endif
                        </div>
                    </div>

                    <!-- Nama & Jabatan -->
                    <div class="mt-4 space-y-0.5">
                        <h3 class="text-xl font-black text-slate-900 dark:text-white">
                            {{ $activeGreeting->teacher->name ?? 'Nama Kepala Sekolah' }}
                        </h3>
                        <p class="text-xs font-semibold text-[#70282C] dark:text-rose-400">
                            {{ $activeGreeting->teacher->position ?? 'Kepala Sekolah' }}
                        </p>
                    </div>
                </div>

                <!-- Card Teks Sambutan (Sisi Kanan dengan Quote Icon Maroon) -->
                <div class="lg:col-span-7" data-aos="fade-left">
                    <div
                        class="bg-[#F4EBE8] dark:bg-slate-800/80 rounded-3xl p-6 sm:p-10 border border-slate-100 dark:border-slate-700 relative">

                        <!-- Top Quote Icon -->
                        <div class="text-[#70282C] dark:text-rose-400 text-5xl font-serif font-black leading-none mb-4">
                            “
                        </div>

                        <!-- Isi Teks Sambutan -->
                        <div
                            class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed space-y-4 font-normal">
                            @if ($activeGreeting)
                                {!! nl2br(e($activeGreeting->greeting_text)) !!}
                            @else
                                <p>Assalamu'alaikum warahmatullahi wabarakatuh.</p>
                                <p>Selamat datang di website resmi SDN Gedong 12. Website ini dihadirkan sebagai media
                                    informasi dan komunikasi bagi seluruh warga sekolah serta masyarakat.</p>
                                <p>Kami berkomitmen untuk memberikan pendidikan yang berkualitas dengan mengembangkan
                                    potensi peserta didik agar menjadi generasi yang berprestasi, berkarakter, dan
                                    berbudaya.</p>
                                <p>Mari bersama-sama menciptakan lingkungan pendidikan yang aman, nyaman, dan
                                    menyenangkan bagi seluruh peserta didik.</p>
                                <p>Wassalamu'alaikum warahmatullahi wabarakatuh.</p>
                            @endif
                        </div>

                        <!-- Bottom Quote Icon -->
                        <div
                            class="text-[#70282C] dark:text-rose-400 text-5xl font-serif font-black leading-none text-right mt-4">
                            ”
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 3. SECTION FASILITAS UNGGULAN -->
    <section id="fasilitas" x-data="{
        activeCard: 0,
        totalCards: {{ $activeFacilities->take(5)->count() }},
        goToCard(index) {
            const track = this.$refs.facilityTrack;
            const cards = track.querySelectorAll('article');
            if (cards[index]) {
                track.scrollTo({
                    left: cards[index].offsetLeft - track.offsetLeft,
                    behavior: 'smooth'
                });
                this.activeCard = index;
            }
        },
        updateActiveCard() {
            const track = this.$refs.facilityTrack;
            const cards = track.querySelectorAll('article');
            if (!cards.length) return;
            const step = cards[0].offsetWidth + 20;
            const idx = Math.round(track.scrollLeft / step);
            this.activeCard = Math.min(Math.max(idx, 0), cards.length - 1);
        }
    }"
        class="py-16 sm:py-24 bg-slate-50/70 dark:bg-slate-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Header Section (Bersih Tanpa Tombol Panah) -->
            <div class="flex items-end justify-between gap-4" data-aos="fade-up">
                <div>
                    <span class="text-xs font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-wider block">
                        Sarana & Prasarana Sekolah
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">
                        Fasilitas Unggulan
                    </h2>
                </div>

                <a href="{{ route('facilities') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-[#70282C] dark:hover:text-rose-400 hover:border-[#70282C] shadow-sm transition shrink-0">
                    <span>Lihat Semua</span>
                    <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <!-- Horizontal Slider Track (5 Fasilitas) -->
            <div x-ref="facilityTrack" @scroll.debounce.50ms="updateActiveCard()"
                class="flex gap-5 sm:gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-3"
                style="scrollbar-width: none; -ms-overflow-style: none;">
                @forelse($activeFacilities->take(5) as $fac)
                    @php
                        $photoUrls = $fac->photos
                            ->map(fn($p) => $p->photos ? Storage::url($p->photos) : null)
                            ->filter()
                            ->values()
                            ->toArray();

                        if (empty($photoUrls)) {
                            $photoUrls = ['https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=800'];
                        }
                    @endphp

                    <article x-data="{
                        activeSlide: 0,
                        slides: @js($photoUrls),
                        next() {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        },
                        prev() {
                            this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
                        }
                    }" style="flex: 0 0 auto; width: clamp(270px, 78vw, 384px);"
                        class="snap-start group flex flex-col bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm hover:shadow-xl hover:shadow-slate-200/60 dark:hover:shadow-black/40 transition-all duration-300 overflow-hidden"
                        data-aos="fade-up">

                        <!-- Area Slider Gambar di Dalam Card -->
                        <div
                            class="relative h-52 sm:h-60 w-full overflow-hidden bg-slate-100 dark:bg-slate-800 select-none">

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

                            <!-- Tombol Navigasi Prev & Next Foto (Muncul jika foto > 1) -->
                            <template x-if="slides.length > 1">
                                <div>
                                    <button @click.prevent.stop="prev()" type="button" aria-label="Foto sebelumnya"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none">
                                        <svg class="size-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>

                                    <button @click.prevent.stop="next()" type="button" aria-label="Foto berikutnya"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none">
                                        <svg class="size-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </template>

                            <!-- Indikator Dots Foto di Bawah Gambar -->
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
                        <div class="flex flex-col flex-1 justify-between p-5 sm:p-6 space-y-4">
                            <div class="space-y-2 text-left">
                                <div class="flex items-center justify-between gap-2">
                                    <span
                                        class="text-[11px] font-bold uppercase tracking-wider text-[#70282C] dark:text-rose-400">
                                        {{ $fac->location }}
                                    </span>
                                </div>

                                <h3
                                    class="font-extrabold text-base sm:text-lg text-slate-900 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 transition-colors line-clamp-1">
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
                                <a href="{{ route('facilities') }}"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#70282C] dark:text-rose-400 hover:underline">
                                    <span>Detail</span>
                                    <svg class="size-3.5 transition-transform group-hover:translate-x-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </article>
                @empty
                    <div
                        class="w-full py-12 text-center bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-500 text-xs sm:text-sm">
                        Belum ada fasilitas unggulan dipublikasikan.
                    </div>
                @endforelse
            </div>

            <!-- Indikator Dotted di Bawah Deretan Card -->
            @if ($activeFacilities->take(5)->count() > 1)
                <div class="flex items-center justify-center gap-2 pt-1">
                    @foreach ($activeFacilities->take(5) as $idx => $fac)
                        <button @click="goToCard({{ $idx }})" type="button"
                            aria-label="Tampilkan fasilitas {{ $idx + 1 }}"
                            class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                            :class="activeCard === {{ $idx }} ?
                                'w-7 bg-[#70282C] dark:bg-rose-400' :
                                'w-2 bg-slate-300 dark:bg-slate-600 hover:bg-[#70282C]/50'">
                        </button>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    <section id="kegiatan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <span
            class="text-xs font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-wider block">Kegiatan</span>

        <!-- 4. SECTION EKSKUL (Slide Card Slider + Dotted Indicator) -->
        <section id="ekskul" class="bg-slate-50/60 dark:bg-slate-900" x-data="{
            activeCard: 0,
            goToCard(index) {
                const track = this.$refs.sliderContainer;
                const cards = track.querySelectorAll('[data-ekskul-card]');
                if (cards[index]) {
                    track.scrollTo({
                        left: cards[index].offsetLeft - track.offsetLeft,
                        behavior: 'smooth'
                    });
                    this.activeCard = index;
                }
            },
            updateActiveCard() {
                const track = this.$refs.sliderContainer;
                const cards = track.querySelectorAll('[data-ekskul-card]');
                if (!cards.length) return;
                const step = cards[0].offsetWidth + 24;
                const idx = Math.round(track.scrollLeft / step);
                this.activeCard = Math.min(Math.max(idx, 0), cards.length - 1);
            }
        }">

            <!-- Header Section -->
            <div class="flex items-end justify-between gap-4" data-aos="fade-up">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">
                        Ekstrakurikuler
                    </h2>
                </div>

                <a href="{{ route('extracurriculars') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-[#70282C] dark:hover:text-rose-400 hover:border-[#70282C] shadow-sm transition shrink-0">
                    <span>Lihat Semua</span>
                    <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <!-- Slider Container (Horizontal Flex Scroll Snap) -->
            <div x-ref="sliderContainer" @scroll.debounce.50ms="updateActiveCard()"
                class="flex items-stretch gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory no-scrollbar py-3"
                style="scrollbar-width: none; -ms-overflow-style: none;">
                @forelse ($activeExtracurricular as $ekskul)
                    @php
                        // Mempersiapkan array foto slider per ekstrakurikuler
                        $galleryImages = [];

                        if (isset($ekskul->photos) && $ekskul->photos->isNotEmpty()) {
                            foreach ($ekskul->photos as $p) {
                                $path = $p->photos ?? ($p->foto_path ?? $p->path);
                                if ($path) {
                                    $galleryImages[] = Storage::url($path);
                                }
                            }
                        }

                        if (empty($galleryImages)) {
                            $singleFoto = $ekskul->photos ?? ($ekskul->foto ?? $ekskul->image);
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

                    <!-- Card Item (Fixed Width 340px agar terstruktur mendatar) -->
                    <div data-ekskul-card
                        class="w-[300px] sm:w-[340px] shrink-0 snap-start space-y-4 text-center group"
                        data-aos="fade-up">

                        <!-- Outer Frame Card (#F4EBE8) -->
                        <div class="relative bg-[#F4EBE8] dark:bg-slate-900 p-3 sm:p-4 rounded-[2.5rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm"
                            x-data="{
                                cardSlide: 0,
                                imgs: @js($galleryImages),
                                nextImg() { if (this.imgs.length) this.cardSlide = (this.cardSlide + 1) % this.imgs.length },
                                prevImg() { if (this.imgs.length) this.cardSlide = (this.cardSlide - 1 + this.imgs.length) % this.imgs.length }
                            }" x-init="if (imgs.length > 1) setInterval(() => nextImg(), 5000)">

                            <!-- Inner Frame Image -->
                            <div class="relative h-[260px] sm:h-[300px] rounded-3xl overflow-hidden bg-slate-200">
                                <template x-for="(img, idx) in imgs" :key="idx">
                                    <img :src="img"
                                        x-on:error="$event.target.src = 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800'"
                                        x-show="cardSlide === idx"
                                        x-transition:enter="transition ease-out duration-700"
                                        x-transition:enter-start="opacity-0 scale-105"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-500"
                                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                        class="absolute inset-0 w-full h-full object-cover">
                                </template>
                            </div>

                            <!-- Carousel Dots Controls di Gambar Card -->
                            <div x-show="imgs.length > 1"
                                class="absolute bottom-6 right-6 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-md flex items-center gap-2 border border-slate-100 dark:border-slate-800 z-10">
                                <button @click="prevImg()" type="button"
                                    class="text-slate-600 dark:text-slate-300 hover:text-[#70282C] transition p-0.5 focus:outline-none">
                                    <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <div class="flex items-center gap-1.5 px-1">
                                    <template x-for="(img, idx) in imgs" :key="idx">
                                        <button @click="cardSlide = idx" type="button"
                                            class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                                            :class="cardSlide === idx ? 'w-5 bg-[#70282C]' :
                                                'w-2 bg-slate-300 dark:bg-slate-600 hover:bg-slate-400'"></button>
                                    </template>
                                </div>

                                <button @click="nextImg()" type="button"
                                    class="text-slate-600 dark:text-slate-300 hover:text-[#70282C] transition p-0.5 focus:outline-none">
                                    <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>

                        </div>

                        <!-- Info Ekstrakurikuler -->
                        <div class="space-y-2">
                            <div>
                                <h3 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white line-clamp-1">
                                    {{ $ekskul->name ?? $ekskul->nama_ekskul }}
                                </h3>
                                <p
                                    class="text-xs sm:text-sm font-bold text-[#70282C] dark:text-rose-400 mt-0.5 line-clamp-1">
                                    {{ $ekskul->schedule ?? ($ekskul->jadwal ?? 'Jadwal belum diatur') }}
                                </p>
                            </div>

                            <!-- Mentor & Telepon -->
                            @php
                                $mentorName = $ekskul->mentor_name ?? null;
                                $phone =
                                    $ekskul->mentor_phone ?? ($ekskul->pembina_phone ?? ($ekskul->no_telp ?? null));
                                $cleanPhone = $phone ? preg_replace('/[^0-9]/', '', $phone) : null;
                                if ($cleanPhone && str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                }
                            @endphp

                            @if ($mentorName || $phone)
                                <div class="pt-2 flex flex-col items-center gap-1.5 text-xs">
                                    @if ($mentorName)
                                        <div class="text-slate-600 dark:text-slate-300 font-medium line-clamp-1">
                                            Mentor: <strong
                                                class="text-slate-900 dark:text-white">{{ $mentorName }}</strong>
                                        </div>
                                    @endif

                                    @if ($phone && $cleanPhone)
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=Halo,%20saya%20ingin%20bertanya%20mengenai%20ekstrakurikuler%20{{ urlencode($ekskul->name ?? $ekskul->nama_ekskul) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 font-semibold text-[11px] border border-emerald-200/60 dark:border-emerald-800/50 transition">
                                            <svg class="size-3.5 fill-current" viewBox="0 0 24 24">
                                                <path
                                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z" />
                                            </svg>
                                            <span>{{ $phone }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                    </div>
                @empty
                    <div class="w-full text-center py-12 text-slate-400 text-xs italic">
                        Belum ada kegiatan ekstrakurikuler.
                    </div>
                @endforelse
            </div>

            <!-- Indikator Dotted di Bawah Deretan Card -->
            @if ($activeExtracurricular->count() > 1)
                <div class="flex items-center justify-center gap-2 mt-4">
                    @foreach ($activeExtracurricular as $idx => $ekskul)
                        <button @click="goToCard({{ $idx }})" type="button"
                            aria-label="Tampilkan ekstrakurikuler {{ $idx + 1 }}"
                            class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                            :class="activeCard === {{ $idx }} ?
                                'w-7 bg-[#70282C] dark:bg-rose-400' :
                                'w-2 bg-slate-300 dark:bg-slate-600 hover:bg-[#70282C]/50'">
                        </button>
                    @endforeach
                </div>
            @endif

        </section>

        <!-- 5. SECTION EVENT SEKOLAH -->
        <section id="events"
            class="py-16 sm:py-24 bg-slate-50/70 dark:bg-slate-800/60 transition-colors duration-300"
            x-data="{
                activeCard: 0,
                goToCard(index) {
                    const track = this.$refs.sliderContainer;
                    const cards = track.querySelectorAll('article[data-event-card]');
                    if (cards[index]) {
                        track.scrollTo({
                            left: cards[index].offsetLeft - track.offsetLeft,
                            behavior: 'smooth'
                        });
                        this.activeCard = index;
                    }
                },
                updateActiveCard() {
                    const track = this.$refs.sliderContainer;
                    const cards = track.querySelectorAll('article[data-event-card]');
                    if (!cards.length) return;
                    const step = cards[0].offsetWidth + 24;
                    const idx = Math.round(track.scrollLeft / step);
                    this.activeCard = Math.min(Math.max(idx, 0), cards.length - 1);
                }
            }">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

                <!-- Header Section -->
                <div class="flex items-end justify-between gap-4" data-aos="fade-up">
                    <div>
                        <span
                            class="text-xs font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-wider block">
                            Agenda & Kegiatan
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">
                            Acara Sekolah
                        </h2>
                    </div>

                    <a href="{{ route('events') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-[#70282C] dark:hover:text-rose-400 hover:border-[#70282C] shadow-sm transition shrink-0">
                        <span>Lihat Semua</span>
                        <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <!-- Slider Container (Horizontal Flex Scroll Snap) -->
                <div x-ref="sliderContainer" @scroll.debounce.50ms="updateActiveCard()"
                    class="flex items-start gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2 -mx-4 px-4 sm:mx-0 sm:px-0"
                    style="scrollbar-width: none; -ms-overflow-style: none;">
                    @forelse ($schoolEvents as $event)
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
                                        x-show="cardSlide === idx"
                                        x-transition:enter="transition ease-out duration-700"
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
                                        <button @click.prevent.stop="prevImg()" type="button"
                                            aria-label="Foto sebelumnya"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none z-10">
                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2.5" d="M15 19l-7-7 7-7" />
                                            </svg>
                                        </button>

                                        <button @click.prevent.stop="nextImg()" type="button"
                                            aria-label="Foto berikutnya"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-slate-100 hover:bg-[#70282C] hover:text-white dark:hover:bg-[#70282C] shadow-md flex items-center justify-center opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-all duration-200 focus:outline-none z-10">
                                            <svg class="size-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2.5" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                <!-- Indikator Dots Foto di Bawah Gambar -->
                                <template x-if="imgs.length > 1">
                                    <div
                                        class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 z-10">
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
                                    <svg class="size-3.5 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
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
                                                :class="expanded ? 'rotate-180' : ''" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2.5" d="M19 9l-7 7-7-7" />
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

                <!-- Indikator Dotted di Bawah Deretan Card -->
                @if ($schoolEvents->count() > 1)
                    <div class="flex items-center justify-center gap-2 pt-1">
                        @foreach ($schoolEvents as $idx => $event)
                            <button @click="goToCard({{ $idx }})" type="button"
                                aria-label="Tampilkan acara {{ $idx + 1 }}"
                                class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                                :class="activeCard === {{ $idx }} ?
                                    'w-7 bg-[#70282C] dark:bg-rose-400' :
                                    'w-2 bg-slate-300 dark:bg-slate-600 hover:bg-[#70282C]/50'">
                            </button>
                        @endforeach
                    </div>
                @endif

            </div>
        </section>
    </section>

    <!-- Tambahkan CSS untuk menyembunyikan scrollbar bawaan browser -->
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <!-- 6. SECTION BERITA (Slide Card Slider) -->
    <section id="berita" class="py-16 sm:py-20 bg-slate-50/60 dark:bg-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Header Section -->
            <div class="flex items-end justify-between gap-4" data-aos="fade-up">
                <div>
                    <span class="text-xs font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-wider block">
                        Informasi Terbaru
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">
                        Prestasi & Informasi Lainnya
                    </h2>
                </div>
                <a href="{{ route('academic-infos.home') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-[#70282C] dark:hover:text-rose-400 hover:border-[#70282C] shadow-sm transition">
                    <span>Lihat Semua</span>
                    <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            @if ($latestInfos->isNotEmpty())
                @php
                    // Berita Pertama dijadikan Featured Hero (Sisi Kiri)
                    $featured = $latestInfos->first();
                    // Berita Sisanya dijadikan List Item (Sisi Kanan)
                    $sideList = $latestInfos->skip(1);
                @endphp

                <!-- Grid Layout 2 Kolom (1 Besar di Kiri, List di Kanan) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    <!-- 1. FEATURED CARD (SISI KIRI - 7 KOLOM) -->
                    <div class="lg:col-span-7 group" data-aos="fade-right">
                        <a href="{{ route('home-news.index') }}" class="block space-y-4">
                            <!-- Frame Foto Berita Utama -->
                            <div
                                class="relative h-[280px] sm:h-[380px] rounded-3xl overflow-hidden bg-slate-200 dark:bg-slate-800 shadow-md border border-slate-100 dark:border-slate-700">
                                @if ($featured->photo)
                                    <img src="{{ Storage::url($featured->photo) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <div
                                        class="w-full h-full flex items-center justify-center text-slate-400 text-xs italic">
                                        No Image Available
                                    </div>
                                @endif

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent">
                                </div>

                                <!-- Badge Tanggal / Kategori -->
                                <div
                                    class="absolute top-4 left-4 bg-[#70282C] text-white font-bold text-[10px] sm:text-xs px-3 py-1.5 rounded-full shadow-md">
                                    {{ isset($featured->publish_date) ? $featured->publish_date : 'Informasi Utama' }}
                                </div>
                            </div>

                            <!-- Info Berita Utama -->
                            <div class="space-y-2">
                                <h3
                                    class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 transition leading-snug">
                                    {{ $featured->title }}
                                </h3>
                                <p
                                    class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                    {{ strip_tags($featured->description ?? $featured->deskripsi) }}
                                </p>
                                <a href="{{ $featured->info_link }}" target="_blank" rel="noopener noreferrer"
                                    class="text-rose-500 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 font-bold text-sm flex items-center gap-1">
                                    Telurusi
                                    <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </a>
                    </div>

                    <!-- 2. LIST ITEMS (SISI KANAN - 5 KOLOM) -->
                    <div class="lg:col-span-5 space-y-4" data-aos="fade-left">
                        @forelse($sideList as $item)
                            <a href="{{ route('home-news.index') }}"
                                class="flex items-center gap-4 p-3 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 shadow-sm hover:shadow-md hover:border-rose-100 dark:hover:border-slate-600 transition group">

                                <!-- Thumbnail Foto -->
                                <div
                                    class="size-20 sm:size-24 rounded-xl overflow-hidden shrink-0 bg-slate-100 dark:bg-slate-700 relative">
                                    @if ($item->photo ?? $item->foto)
                                        <img src="{{ asset('storage/' . ($item->photo ?? $item->foto)) }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div
                                            class="w-full h-full flex items-center justify-center text-slate-400 text-[10px] italic">
                                            No Image
                                        </div>
                                    @endif
                                </div>

                                <!-- Detail Singkat -->
                                <div class="flex-1 min-w-0 space-y-1">
                                    <span class="text-[10px] font-bold text-[#70282C] dark:text-rose-400 block">
                                        {{ isset($item->created_at) ? $item->created_at->format('d M Y') : 'Pengumuman' }}
                                    </span>
                                    <h4
                                        class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white line-clamp-2 group-hover:text-[#70282C] dark:group-hover:text-rose-400 transition leading-tight">
                                        {{ $item->title ?? $item->judul }}
                                    </h4>
                                    <p
                                        class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 leading-relaxed">
                                        {{ strip_tags($item->description ?? $item->deskripsi) }}
                                    </p>
                                </div>

                            </a>
                        @empty
                            <div
                                class="py-8 text-center text-slate-400 text-xs italic border border-dashed border-slate-200 dark:border-slate-700 rounded-2xl">
                                Belum ada informasi tambahan lainnya.
                            </div>
                        @endforelse
                    </div>

                </div>
            @else
                <div class="text-center py-12 text-slate-400 text-xs sm:text-sm italic">
                    Belum ada informasi yang dipublikasikan.
                </div>
            @endif

        </div>
    </section>

    <!-- 7. GOOGLE MAPS EMBED SECTION -->
    <section id="lokasi" class="py-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" data-aos="fade-up">
            <div>
                <span class="text-xs font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-wider block">Lokasi
                    Sekolah</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">Peta Petunjuk Arah</h2>
            </div>

            <div
                class="rounded-3xl overflow-hidden shadow-lg border border-slate-100 dark:border-slate-800 h-[350px] sm:h-[420px]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2845.192723861279!2d106.85378907316856!3d-6.301355561666852!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed86f5d99e0f%3A0x8e852989c76e8861!2sSdn%20Gedong%2012%20Pagi!5e1!3m2!1sid!2sid!4v1792046652159!5m2!1sid!2sid"
                    class="w-full h-full border-0" allowfullscreen="" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>
        </div>
    </section>

</x-app-layout>
