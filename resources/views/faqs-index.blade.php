<x-app-layout>
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

    <section class="pt-6 sm:pt-10 pb-12 sm:pb-16 bg-slate-50/60 dark:bg-slate-900 min-h-[85vh] flex items-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 w-full space-y-6">

            <!-- Alert Success & Error -->
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show"
                    class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 flex items-center justify-between text-emerald-800 dark:text-emerald-200 text-xs sm:text-sm font-semibold shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="size-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" type="button"
                        class="text-emerald-500 hover:text-emerald-700">✕</button>
                </div>
            @elseif (session('error'))
                <div x-data="{ show: true }" x-show="show"
                    class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 flex items-center justify-between text-rose-800 dark:text-rose-200 text-xs sm:text-sm font-semibold shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="size-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" type="button" class="text-rose-500 hover:text-rose-700">✕</button>
                </div>
            @endif

            <!-- Main Container Card (#F4EBE8 Frame) -->
            <div class="bg-[#F4EBE8] dark:bg-slate-800 p-6 sm:p-10 rounded-[2.5rem] border border-rose-100/60 dark:border-slate-700/60 shadow-md space-y-8"
                x-data="{ activeTab: 'question' }">

                <!-- Tab Toggle Pills (Pertanyaan vs Komplain) -->
                <div class="flex justify-center">
                    <div
                        class="bg-white/80 dark:bg-slate-900/80 p-1.5 rounded-full shadow-inner border border-slate-200/60 dark:border-slate-700 flex items-center gap-1">
                        <button type="button" @click="activeTab = 'question'"
                            :class="activeTab === 'question' ? 'bg-[#70282C] text-white shadow-md' :
                                'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-500'"
                            class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 focus:outline-none">
                            Pertanyaan Umum
                        </button>
                        <button type="button" @click="activeTab = 'complaint'"
                            :class="activeTab === 'complaint' ? 'bg-[#70282C] text-white shadow-md' :
                                'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-slate-500'"
                            class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 focus:outline-none">
                            Form Komplain
                        </button>
                    </div>
                </div>

                <!-- TAB 1: PERTANYAAN (DROPDOWN ACCORDION JAWABAN) -->
                <div x-show="activeTab === 'question'" x-transition class="space-y-4">
                    <div class="text-center pb-2">
                        <h2 class="text-lg font-black text-slate-900 dark:text-white">Pertanyaan Sering Diajukan (FAQ)
                        </h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Klik pada pertanyaan untuk melihat jawaban
                            resmi dari sekolah.</p>
                    </div>

                    <div class="space-y-3">
                        @foreach ($faqs as $index => $faq)
                            <div x-data="{ open: false }"
                                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700 overflow-hidden shadow-sm transition">
                                <button @click="open = !open" type="button"
                                    class="w-full text-left px-5 py-4 flex items-center justify-between gap-4 font-bold text-xs sm:text-sm text-slate-800 dark:text-white hover:text-[#70282C] transition">
                                    <span>{{ $faq->question_text }}</span>
                                    <svg class="size-4 shrink-0 transition-transform duration-300"
                                        :class="open ? 'rotate-180 text-[#70282C]' : 'text-slate-400'" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse x-cloak
                                    class="faq-content px-5 pb-4 text-xs text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3 bg-slate-50/50 dark:bg-slate-900/50">
                                    {!! $faq->answer_text !!}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Kontak Pertanyaan Lebih Lanjut (Mengikuti Styling Card FAQ) -->
                    <div class="pt-2">
                        <div
                            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-700 p-5 shadow-sm space-y-4">
                            <div class="text-center space-y-1">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-800 dark:text-white">
                                    Masih Memiliki Pertanyaan Lain?
                                </h3>
                                <p class="text-[11px] sm:text-xs text-slate-600 dark:text-slate-400">
                                    Hubungi layanan informasi resmi SDN Gedong 12 melalui kontak di bawah ini:
                                </p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <!-- Kontak Operator Sekolah (WhatsApp / Telepon) -->
                                <a href="https://wa.me/6281314882761" target="_blank" rel="noopener noreferrer"
                                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800 hover:border-[#70282C] dark:hover:border-[#70282C] transition group">
                                    <div
                                        class="size-9 rounded-lg bg-[#70282C]/10 dark:bg-[#70282C]/30 text-[#70282C] dark:text-rose-400 flex items-center justify-center shrink-0">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <span
                                            class="block text-[10px] font-semibold text-slate-800 dark:text-white uppercase tracking-wider">Operator
                                            Sekolah</span>
                                        <span
                                            class="block text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 truncate">
                                            0813-1488-2761
                                        </span>
                                    </div>
                                </a>

                                <!-- Email Resmi Sekolah -->
                                <a href="mailto:sdnegerigedong12pagi@gmail.com"
                                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800 hover:border-[#70282C] dark:hover:border-[#70282C] transition group">
                                    <div
                                        class="size-9 rounded-lg bg-[#70282C]/10 dark:bg-[#70282C]/30 text-[#70282C] dark:text-rose-400 flex items-center justify-center shrink-0">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <span
                                            class="block text-[10px] font-semibold text-slate-800 dark:text-white uppercase tracking-wider">Email
                                            Resmi</span>
                                        <span
                                            class="block text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 truncate">
                                            sdnegerigedong12pagi@gmail.com
                                        </span>
                                    </div>
                                </a>

                                <!-- Instagram Resmi Sekolah -->
                                <a href="https://instagram.com/sdngedong12pagi" target="_blank" rel="noopener noreferrer"
                                    class="flex items-center gap-3 p-3 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800 hover:border-[#70282C] dark:hover:border-[#70282C] transition group">
                                    <div
                                        class="size-9 rounded-lg bg-[#70282C]/10 dark:bg-[#70282C]/30 text-[#70282C] dark:text-rose-400 flex items-center justify-center shrink-0">
                                        <svg class="size-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <rect width="20" height="20" x="2" y="2" rx="5"
                                                ry="5" stroke-width="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zm1.5-4.87h.01" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <span
                                            class="block text-[10px] font-semibold text-slate-800 dark:text-white uppercase tracking-wider">Instagram</span>
                                        <span
                                            class="block text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#70282C] dark:group-hover:text-rose-400 truncate">
                                            @sdngedong12pagi
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    /* Mengembalikan format Rich Text Quill.js di Front-End */
                    .faq-content p {
                        margin-bottom: 0.5rem;
                    }

                    .faq-content p:last-child {
                        margin-bottom: 0;
                    }

                    .faq-content ol {
                        list-style-type: decimal;
                        padding-left: 1.5rem;
                        margin-bottom: 0.5rem;
                    }

                    .faq-content ul {
                        list-style-type: disc;
                        padding-left: 1.5rem;
                        margin-bottom: 0.5rem;
                    }

                    /* Khusus Quill v2 yang merender bullet/ordered menggunakan <ol> + data-list */
                    .faq-content li[data-list="ordered"] {
                        list-style-type: decimal;
                    }

                    .faq-content li[data-list="bullet"] {
                        list-style-type: disc;
                    }

                    .faq-content li {
                        margin-bottom: 0.25rem;
                    }

                    .faq-content strong,
                    .faq-content b {
                        font-weight: 700;
                        color: #1e293b;
                    }

                    .faq-content em,
                    .faq-content i {
                        font-style: italic;
                    }

                    .faq-content u {
                        text-decoration: underline;
                    }

                    .faq-content a {
                        color: #991b1b;
                        text-decoration: underline;
                    }
                </style>

                <!-- TAB 2: FORM KOMPLAIN -->
                <form action="{{ route('complaints.store') }}" method="POST" x-show="activeTab === 'complaint'"
                    x-transition class="space-y-5" x-cloak>
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kode Referral -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                                Kode Referral <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="referral_code" placeholder="Contoh: REF-12345"
                                class="w-full px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-white focus:ring-2 focus:ring-[#70282C] transition placeholder:text-slate-400">
                            @error('referral_code')
                                <span class="text-[11px] text-rose-500 font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nama Pengirim -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                                Nama Pengirim <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="sender_name" required
                                placeholder="Masukkan nama lengkap pengirim"
                                class="w-full px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-white focus:ring-2 focus:ring-[#70282C] transition placeholder:text-slate-400">
                            @error('sender_name')
                                <span class="text-[11px] text-rose-500 font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nomor Telepon -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                                Nomor Telepon / WA <span class="text-rose-500">*</span>
                            </label>
                            <input type="tel" name="sender_phone" required placeholder="0812xxxxxxxx"
                                class="w-full px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-white focus:ring-2 focus:ring-[#70282C] transition placeholder:text-slate-400">
                            @error('sender_phone')
                                <span class="text-[11px] text-rose-500 font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Kategori Komplain -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                                Kategori Komplain <span class="text-rose-500">*</span>
                            </label>
                            <select name="category" required
                                class="w-full px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-white focus:ring-2 focus:ring-[#70282C] transition">
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                <option value="infrastructure">Infrastruktur & Sarana Prasarana</option>
                                <option value="learning">Kegiatan Belajar Mengajar (KBM)</option>
                                <option value="others">Lainnya</option>
                            </select>
                            @error('category')
                                <span class="text-[11px] text-rose-500 font-medium">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Pesan Komplain -->
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800 dark:text-slate-200">
                            Pesan / Detail Komplain <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="message" rows="4" required placeholder="Tuliskan komplain atau keluhan Anda secara detail..."
                            class="w-full px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-800 dark:text-white focus:ring-2 focus:ring-[#70282C] transition placeholder:text-slate-400 leading-relaxed"></textarea>
                        @error('message')
                            <span class="text-[11px] text-rose-500 font-medium">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 pt-3">
                        <button type="reset"
                            class="px-6 py-2.5 rounded-full border border-slate-300 dark:border-slate-600 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-7 py-2.5 rounded-full bg-[#70282C] hover:bg-[#591f23] text-white text-xs font-bold shadow-md hover:shadow-lg transition">
                            Kirim Komplain
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </section>
</x-app-layout>
