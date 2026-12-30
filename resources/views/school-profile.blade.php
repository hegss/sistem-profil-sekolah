<x-app-layout>
    <!-- 1. SECTION SEJARAH SEKOLAH -->
    <section id="sejarah" class="py-14 sm:py-22 bg-slate-50/60 dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <!-- Foto Slider Sejarah Statis (Sisi Kiri - 3 Foto Carousel Rounded) -->
                <div class="lg:col-span-5" data-aos="fade-right">
                    <div class="relative bg-[#F4EBE8] dark:bg-slate-800 p-2.5 sm:p-3.5 rounded-[2.5rem] shadow-sm border border-rose-100/60 dark:border-slate-700/60"
                        x-data="{
                            activeSlide: 0,
                            images: [
                                '{{ asset('images/img_sejarah_1.jpg') }}',
                                '{{ asset('images/img_sejarah_2.jpg') }}',
                                '{{ asset('images/img_sejarah_3.jpg') }}'
                            ],
                            next() { this.activeSlide = (this.activeSlide + 1) % this.images.length },
                            prev() { this.activeSlide = (this.activeSlide - 1 + this.images.length) % this.images.length }
                        }" x-init="setInterval(() => next(), 5000)">

                        <!-- Frame Slider Gambar Statis -->
                        <div class="relative h-[300px] sm:h-[400px] rounded-3xl overflow-hidden bg-slate-200">
                            <template x-for="(img, idx) in images" :key="idx">
                                <img :src="img"
                                    x-on:error="$event.target.src = 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1200'"
                                    x-show="activeSlide === idx" x-transition:enter="transition ease-out duration-700"
                                    x-transition:enter-start="opacity-0 scale-105"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-500"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    class="absolute inset-0 w-full h-full object-cover">
                            </template>
                        </div>

                        <!-- Indikator Dots Controls -->
                        <div
                            class="absolute bottom-5 right-5 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-md flex items-center gap-2 border border-slate-100 dark:border-slate-800 z-10">
                            <button @click="prev()"
                                class="text-slate-600 dark:text-slate-300 hover:text-[#70282C] transition p-0.5 focus:outline-none">
                                <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>

                            <div class="flex items-center gap-1.5 px-1">
                                <template x-for="(img, idx) in images" :key="idx">
                                    <button @click="activeSlide = idx"
                                        class="h-2 rounded-full transition-all duration-300 focus:outline-none"
                                        :class="activeSlide === idx ? 'w-5 bg-[#70282C]' :
                                            'w-2 bg-slate-300 dark:bg-slate-600 hover:bg-slate-400'"></button>
                                </template>
                            </div>

                            <button @click="next()"
                                class="text-slate-600 dark:text-slate-300 hover:text-[#70282C] transition p-0.5 focus:outline-none">
                                <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Teks Narasi Sejarah Statis (Sisi Kanan) -->
                <div class="lg:col-span-7 space-y-4 sm:space-y-6" data-aos="fade-left">
                    <div>
                        <span
                            class="text-xs sm:text-sm font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-widest block">
                            KILAS BALIK
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white mt-1">
                            Sejarah SDN Gedong 12 Pagi
                        </h2>
                    </div>

                    <div
                        class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed space-y-4 text-justify">
                        <p>
                            SDN Gedong 12 Pagi merupakan sekolah dasar negeri yang terletak di Jl. Raya Condet,
                            Kelurahan Gedong, Kecamatan Pasar Rebo,
                            Kota JAKARTA TIMUR, Provinsi DKI JAKARTA. Sekolah ini memiliki luas tanah 7.857 meter
                            persegi dan beroperasi dengan waktu
                            penyelenggaraan sehari penuh selama 5 hari. SDN Gedong 12 Pagi memiliki reputasi yang baik,
                            terbukti dengan akreditasi A yang
                            diraih pada tanggal 27 November 2017 dengan nomor sertifikat 255/BAP-SM/DKI/2017. Sekolah
                            ini juga dilengkapi dengan akses
                            internet dan menggunakan listrik PLN.
                        </p>
                        <p>
                            Sekolah ini di bawah naungan Pemerintah Daerah dan memiliki nomor SK Pendirian 1929 TAHUN
                            2013 yang diterbitkan pada tanggal 13-12-1984.
                            Nomor SK Operasional sekolah ini adalah 1929 TAHUN 2013 yang diterbitkan pada tanggal
                            01-01-1986.
                        </p>
                        <p>
                            SDN Gedong 12 Pagi memiliki komitmen untuk memberikan pendidikan berkualitas kepada para
                            siswanya. Hal ini dibuktikan dengan
                            fasilitas yang memadai, tenaga pengajar yang profesional, dan program pembelajaran yang
                            inovatif. Sekolah ini juga terbuka untuk
                            menerima siswa baru dengan berbagai latar belakang.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SECTION VISI DAN MISI (High-Contrast & Professional Highlight) -->
    <section class="py-16 sm:py-24 bg-slate-50/80 dark:bg-slate-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10" data-aos="fade-up">

            <!-- Section Header -->
            <div class="text-center space-y-2">
                <span
                    class="text-xs sm:text-sm font-bold inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[#70282C] dark:text-rose-400 uppercase tracking-widest">
                    Arah & Tujuan Sekolah
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                    Visi & Misi SDN Gedong 12 Pagi
                </h2>
            </div>

            <!-- HIGHLIGHT VISI (Maroon Hero Banner Card) -->
            <div
                class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#70282C] via-[#5c1f23] to-[#3f1316] p-8 sm:p-12 text-center text-white shadow-xl shadow-[#70282C]/20">
                <!-- Dekorasi Cahaya & Ikon Kutipan Halus -->
                <div class="pointer-events-none absolute -top-24 -right-24 size-64 rounded-full bg-white/5 blur-2xl">
                </div>
                <div
                    class="pointer-events-none absolute -bottom-24 -left-24 size-64 rounded-full bg-amber-400/10 blur-2xl">
                </div>

                <div class="relative z-10 max-w-3xl mx-auto space-y-4">
                    <span
                        class="inline-block px-3.5 py-1.5 rounded-xl text-white text-xs font-bold uppercase tracking-wider shadow-sm">
                        Visi Sekolah
                    </span>

                    <blockquote
                        class="text-xl sm:text-2xl md:text-3xl font-extrabold leading-snug tracking-tight text-white">
                        “Mewujudkan insan pembelajar yang berakhlak mulia, inklusif, kreatif, berkarakter, dan cinta
                        lingkungan.”
                    </blockquote>

                    <div class="pt-2 flex justify-center">
                        <span class="h-1 w-16 rounded-full bg-amber-300/80"></span>
                    </div>
                </div>
            </div>

            <!-- HIGHLIGHT MISI (Structured Professional Card) -->
            <div
                class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-lg shadow-slate-200/40 dark:shadow-none p-6 sm:p-10">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-6 mb-6 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <span
                            class="px-3.5 py-1.5 rounded-xl bg-[#70282C] text-white text-xs font-bold uppercase tracking-wider shadow-sm">
                            Misi Sekolah
                        </span>
                        <span class="text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">
                            6 Pilar Utama Penyelenggaraan Pendidikan
                        </span>
                    </div>
                </div>

                <ol class="grid grid-cols-1 gap-4">
                    <li
                        class="group flex items-start gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 hover:border-[#70282C]/30 hover:bg-[#70282C]/[0.03] transition duration-200">
                        <span
                            class="size-8 rounded-xl bg-[#70282C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:scale-105 transition">
                            01
                        </span>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            Melaksanakan pembinaan akhlak mulia melalui pembiasaan dan pengalaman ajaran agama.
                        </p>
                    </li>

                    <li
                        class="group flex items-start gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 hover:border-[#70282C]/30 hover:bg-[#70282C]/[0.03] transition duration-200">
                        <span
                            class="size-8 rounded-xl bg-[#70282C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:scale-105 transition">
                            02
                        </span>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            Mendorong pemahaman konseptual yang mendalam dengan mengembangkan strategi pembelajaran yang
                            menekankan pada keterkaitan antar materi dan aplikasi nyata dalam kehidupan.
                        </p>
                    </li>

                    <li
                        class="group flex items-start gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 hover:border-[#70282C]/30 hover:bg-[#70282C]/[0.03] transition duration-200">
                        <span
                            class="size-8 rounded-xl bg-[#70282C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:scale-105 transition">
                            03
                        </span>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            Mengintegrasikan nilai-nilai kolaboratif dan interdisipliner dalam proses belajar untuk
                            membentuk karakter pembelajar abad ke-21.
                        </p>
                    </li>

                    <li
                        class="group flex items-start gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 hover:border-[#70282C]/30 hover:bg-[#70282C]/[0.03] transition duration-200">
                        <span
                            class="size-8 rounded-xl bg-[#70282C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:scale-105 transition">
                            04
                        </span>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            Mengoptimalkan peran guru sebagai fasilitator yang mendampingi siswa menggali pengetahuan
                            secara aktif dan bermakna.
                        </p>
                    </li>

                    <li
                        class="group flex items-start gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 hover:border-[#70282C]/30 hover:bg-[#70282C]/[0.03] transition duration-200">
                        <span
                            class="size-8 rounded-xl bg-[#70282C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:scale-105 transition">
                            05
                        </span>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            Mendorong penggunaan teknologi dan media pembelajaran inovatif untuk memperkaya pengalaman
                            belajar dan memperluas cakrawala berpikir siswa.
                        </p>
                    </li>

                    <li
                        class="group flex items-start gap-4 p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/60 hover:border-[#70282C]/30 hover:bg-[#70282C]/[0.03] transition duration-200">
                        <span
                            class="size-8 rounded-xl bg-[#70282C] text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5 shadow-sm group-hover:scale-105 transition">
                            06
                        </span>
                        <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed font-medium">
                            Mendorong partisipasi aktif dalam meningkatkan kesadaran dan kepedulian lingkungan.
                        </p>
                    </li>
                </ol>
            </div>

        </div>
    </section>

    <!-- 3. SECTION PIMPINAN SEKOLAH -->
    <section class="py-12 bg-slate-50/50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 text-center" data-aos="fade-up">

            <div>
                <span
                    class="text-xs sm:text-sm font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-widest block">
                    PIMPINAN SEKOLAH
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">
                    Kepala Sekolah dan Wakil
                </h2>
            </div>

            <!-- 1. Card Kepala Sekolah (Sendiri di Tengah) -->
            <div class="max-w-[260px] sm:max-w-[270px] mx-auto">
                <div class="space-y-3 w-full" data-aos="zoom-in" data-aos-delay="100">
                    <div
                        class="bg-[#F4EBE8] dark:bg-slate-800 p-2.5 sm:p-3 rounded-[1.75rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm">
                        <div class="h-[250px] sm:h-[270px] rounded-2xl overflow-hidden bg-slate-200">
                            @if ($headmaster && $headmaster->photo)
                                <img src="{{ Storage::url($headmaster->photo) }}"
                                    alt="{{ $headmaster->name ?? 'Kepala Sekolah' }}"
                                    class="w-full h-full object-cover object-top">
                            @else
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800"
                                    alt="Kepala Sekolah" class="w-full h-full object-cover object-top">
                            @endif
                        </div>
                    </div>
                    <div class="pt-0.5">
                        <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white">
                            {{ $headmaster->name ?? 'Kepala Sekolah' }}
                        </h3>
                        <p class="text-[11px] sm:text-xs font-bold text-[#70282C] dark:text-rose-400 mt-0.5">
                            {{ $headmaster->position ?? 'Kepala Sekolah' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. Dua Card Wakil Kepala Sekolah (Di Bawah Kepala Sekolah) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8 max-w-[540px] mx-auto pt-1">

                <!-- Card Wakil Kepala Sekolah 1 -->
                <div class="space-y-3 w-full max-w-[240px] sm:max-w-none mx-auto" data-aos="zoom-in"
                    data-aos-delay="200">
                    <div
                        class="bg-[#F4EBE8] dark:bg-slate-800 p-2.5 sm:p-3 rounded-[1.75rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm">
                        <div class="h-[230px] sm:h-[250px] rounded-2xl overflow-hidden bg-slate-200">
                            @if ($viceheadmaster && $viceheadmaster->photo)
                                <img src="{{ Storage::url($viceheadmaster->photo) }}"
                                    alt="{{ $viceheadmaster->name ?? 'Wakil Kepala Sekolah 1' }}"
                                    class="w-full h-full object-cover object-top">
                            @else
                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800"
                                    alt="Wakil Kepala Sekolah 1" class="w-full h-full object-cover object-top">
                            @endif
                        </div>
                    </div>
                    <div class="pt-0.5">
                        <h3 class="text-base font-black text-slate-900 dark:text-white">
                            {{ $viceheadmaster->name ?? 'Wakil Kepala Sekolah 1' }}
                        </h3>
                        <p class="text-[11px] sm:text-xs font-bold text-[#70282C] dark:text-rose-400 mt-0.5">
                            {{ $viceheadmaster->position ?? 'Wakil Kepala Sekolah' }}
                        </p>
                    </div>
                </div>

                <!-- Card Wakil Kepala Sekolah 2 -->
                <div class="space-y-3 w-full max-w-[240px] sm:max-w-none mx-auto" data-aos="zoom-in"
                    data-aos-delay="250">
                    <div
                        class="bg-[#F4EBE8] dark:bg-slate-800 p-2.5 sm:p-3 rounded-[1.75rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm">
                        <div class="h-[230px] sm:h-[250px] rounded-2xl overflow-hidden bg-slate-200">
                            @if ($viceheadmaster2 && $viceheadmaster2->photo)
                                <img src="{{ Storage::url($viceheadmaster2->photo) }}"
                                    alt="{{ $viceheadmaster2->name ?? 'Wakil Kepala Sekolah 2' }}"
                                    class="w-full h-full object-cover object-top">
                            @else
                                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800"
                                    alt="Wakil Kepala Sekolah 2" class="w-full h-full object-cover object-top">
                            @endif
                        </div>
                    </div>
                    <div class="pt-0.5">
                        <h3 class="text-base font-black text-slate-900 dark:text-white">
                            {{ $viceheadmaster2->name ?? 'Wakil Kepala Sekolah 2' }}
                        </h3>
                        <p class="text-[11px] sm:text-xs font-bold text-[#70282C] dark:text-rose-400 mt-0.5">
                            {{ $viceheadmaster2->position ?? 'Wakil Kepala Sekolah' }}
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 4. SECTION TENAGA PENDIDIK / GURU -->
    <section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 text-center" data-aos="fade-up">

            <div>
                <span
                    class="text-xs sm:text-sm font-bold text-[#70282C] dark:text-rose-400 uppercase tracking-widest block">
                    TENAGA PENDIDIK
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white mt-1">
                    Guru
                </h2>
            </div>

            <!-- Grid Guru 6 Kolom di Desktop (Sesuai Layout Gambar 12) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6">
                @forelse ($teachers as $teacher)
                    <div class="space-y-3 group" data-aos="fade-up">
                        <div
                            class="bg-[#F4EBE8] dark:bg-slate-800 p-2 sm:p-3 rounded-[2rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm transition-transform duration-300 group-hover:-translate-y-1">
                            <div class="h-[180px] sm:h-[220px] rounded-2xl overflow-hidden bg-slate-200">
                                @if ($teacher->photo)
                                    <img src="{{ Storage::url($teacher->photo) }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 font-bold text-xs">
                                        {{ strtoupper(substr($teacher->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white line-clamp-1">
                                {{ $teacher->name }}
                            </h4>
                            <p
                                class="text-[10px] sm:text-xs font-semibold text-[#70282C] dark:text-rose-400 line-clamp-1">
                                {{ $teacher->position ?? 'Guru Kelas' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-slate-400 text-xs italic">
                        Belum ada data guru yang terdaftar.
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- 5. SECTION TENAGA ADMINISTRASI -->
    <section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 text-center" data-aos="fade-up">
            <div>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white mt-1">
                    Tenaga Administrasi
                </h2>
            </div>

            <!-- Grid Tenaga Administrasi 6 Kolom di Desktop (Sesuai Layout Gambar 12) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6">
                @forelse ($edu_personnels as $edu_personnel)
                    <div class="space-y-3 group" data-aos="fade-up">
                        <div
                            class="bg-[#F4EBE8] dark:bg-slate-800 p-2 sm:p-3 rounded-[2rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm transition-transform duration-300 group-hover:-translate-y-1">
                            <div class="h-[180px] sm:h-[220px] rounded-2xl overflow-hidden bg-slate-200">
                                @if ($edu_personnel->photo)
                                    <img src="{{ Storage::url($edu_personnel->photo) }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 font-bold text-xs">
                                        {{ strtoupper(substr($edu_personnel->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white line-clamp-1">
                                {{ $edu_personnel->name }}
                            </h4>
                            <p
                                class="text-[10px] sm:text-xs font-semibold text-[#70282C] dark:text-rose-400 line-clamp-1">
                                {{ $edu_personnel->position }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-slate-400 text-xs italic">
                        Belum ada data tenaga administrasi yang terdaftar.
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- 6. SECTION KARYAWAN -->
    <section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 text-center" data-aos="fade-up">
            <div>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white mt-1">
                    Penjaga Sekolah dan Tenaga Kebersihan
                </h2>
            </div>

            <!-- Grid Tenaga Administrasi 6 Kolom di Desktop (Sesuai Layout Gambar 12) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6">
                @forelse ($employees as $employee)
                    <div class="space-y-3 group" data-aos="fade-up">
                        <div
                            class="bg-[#F4EBE8] dark:bg-slate-800 p-2 sm:p-3 rounded-[2rem] border border-rose-100/60 dark:border-slate-700/60 shadow-sm transition-transform duration-300 group-hover:-translate-y-1">
                            <div class="h-[180px] sm:h-[220px] rounded-2xl overflow-hidden bg-slate-200">
                                @if ($employee->photo)
                                    <img src="{{ Storage::url($employee->photo) }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 font-bold text-xs">
                                        {{ strtoupper(substr($employee->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white line-clamp-1">
                                {{ $employee->name }}
                            </h4>
                            <p
                                class="text-[10px] sm:text-xs font-semibold text-[#70282C] dark:text-rose-400 line-clamp-1">
                                {{ $employee->position }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-slate-400 text-xs italic">
                        Belum ada data tenaga kebersihan / penjaga sekolah.
                    </div>
                @endforelse
            </div>

        </div>
    </section>

</x-app-layout>
