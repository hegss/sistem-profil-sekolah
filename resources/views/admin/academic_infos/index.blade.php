<x-admin-layout>
    <!-- Wrapper Utama (Fit Layar & Scroll Intern untuk Tabel) -->
    <div x-data="{ openDeleteModal: false, deleteUrl: '', infoName: '' }" class="p-6 space-y-4 flex flex-col h-full overflow-hidden">

        <!-- Header Halaman & Form Pencarian + Tombol Tambah -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 shrink-0">
            <div>
                <h1 class="text-xl font-bold text-red-900 dark:text-white">Informasi Akademik</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400">Kelola nama, deskripsi, dan informasi lainnya.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Form Pencarian -->
                <form action="{{ route('academic_infos.index') }}" method="get" class="relative flex-1 md:w-64">
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Cari judul informasi, kategori, deskripsi..."
                        class="w-full text-xs pl-9 pr-8 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white focus:outline-none focus:border-red-900 dark:focus:border-amber-400">

                    <!-- Icon Search -->
                    <x-search-icon class="size-4 absolute left-3 top-2.5 text-gray-400" />

                    <!-- Tombol Reset Search (Muncul jika ada keyword) -->
                    @if (request('search'))
                        <a href="{{ route('academic_infos.index') }}"
                            class="absolute right-2.5 top-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                            title="Clear search">
                            <x-clear-icon class="size-4" />
                        </a>
                    @endif
                </form>

                <!-- Tomboh tambah facilitie -->
                <a href="{{ route('academic_infos.create') }}"
                    class="flex items-center gap-2 px-4 py-2 bg-red-900 hover:bg-red-950 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <x-plus-icon class="size-4" />
                    Tambah
                </a>
            </div>
        </div>

        <!-- Card Container Tabel -->
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col flex-1 min-h-0 overflow-hidden">

            <!-- Table Area (Overflow-x auto untuk responsif di layar kecil) -->
            <div class="overflow-x-auto overflow-y-auto flex-1 custom-scrollbar">
                <table class="w-full text-left text-xs border-collapse">

                    <!-- Table Header -->
                    <thead
                        class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold sticky top-0 border-b border-gray-100 dark:border-gray-700 z-10">
                        <tr>
                            <th class="py-3.5 px-4 w-16 text-center">No</th>
                            <th class="py-3.5 px-4">Judul Informasi</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Tanggal Unggah</th>
                            <th class="py-3.5 px-4">Deskripsi</th>
                            <th class="py-3.5 px-4">Informasi Link</th>
                            <th class="py-3.5 px-4 max-w-xs">Status</th>
                            <th class="py-3.5 px-4 text-center w-28">Aksi</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60 text-gray-700 dark:text-gray-200">
                        @forelse ($academic_infos as $info)
                            <!-- Baris ekstrakurikuler -->
                            <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-700/40 transition">
                                <td class="py-3 px-4 text-center font-mono text-gray-400">{{ $loop->iteration }}</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <!-- Foto Informasi -->
                                        <img class="size-9 rounded-full object-cover border border-gray-200 dark:border-gray-600 shrink-0"
                                            src="{{ $info->photo ? Storage::url($info->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($info->title) . '&background=fef3c6&color=e17100' }}"
                                            alt="{{ $info->title }}">

                                        <!-- Judul Informasi -->
                                        <div class="flex flex-col">
                                            <span
                                                class="font-bold text-gray-900 dark:text-white leading-tight">{{ $info->title }}</span>
                                        </div>
                                    </div>
                                </td>
                                <!-- Kategory Informasi -->
                                <td class="py-3 px-4 dark:text-white">
                                    @if ($info->category == 'achievement')
                                        <span
                                            class="px-2 py-1 text-[10px] font-bold rounded-full bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300">
                                            Prestasi
                                        </span>
                                    @elseif ($info->category == 'scholarship')
                                        <span
                                            class="px-2 py-1 text-[10px] font-bold rounded-full bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300">
                                            Beasiswa
                                        </span>
                                    @elseif ($info->category == 'general_info')
                                        <span
                                            class="px-2 py-1 text-[10px] font-bold rounded-full bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300">
                                            Informasi Umum
                                        </span>
                                    @endif
                                </td>
                                <!-- Tanggal Unggah -->
                                <td class="py-3 px-4 text-gray-500 dark:text-white">
                                    {{ $info->publish_date }}</td>
                                <!-- Deskripsi Informasi -->
                                <td class="py-3 px-4 text-gray-500 dark:text-gray-400 truncate max-w-xs">
                                    {{ Str::limit($info->description, 60) }}</td>
                                <!-- Link Utama Informasi -->
                                <td class="py-3 px-4 text-blue-600 underline dark:text-white">
                                    @if ($info->info_link)
                                        {{ $info->info_link }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <!-- Status Aktif -->
                                <td class="py-3 px-4 text-center">
                                    @if ($info->is_active)
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('academic_infos.edit', $info->id) }}"
                                            class="p-1.5 rounded-lg text-red-900 hover:bg-amber-50 dark:hover:bg-amber-950/40 transition"
                                            title="Edit Extrakurikuler">
                                            <x-edit-icon class="size-4" />
                                        </a>
                                        <button type="button"
                                            @click="openDeleteModal = true; deleteUrl = '{{ route('academic_infos.destroy', $info->id) }}'; facilityName = '{{ addslashes($info->title) }}'"
                                            class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 transition"
                                            title="Hapus Ekstrakurikuler">
                                            <x-trash-icon class="size-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-gray-400">
                                    @if (request('search'))
                                        Pencarian "<span class="font-semibold">{{ request('search') }}</span>" tidak
                                        ditemukan.
                                    @else
                                        Belum ada data informasi akademik.
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- Footer Pagination -->
            <div
                class="px-4 py-3 bg-gray-50/50 dark:bg-gray-700/30 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">

                <!-- Informasi Jumlah Data -->
                <div>
                    Menampilkan <span
                        class="font-semibold text-gray-700 dark:text-gray-200">{{ $academic_infos->firstItem() ?? 0 }}</span>
                    - <span
                        class="font-semibold text-gray-700 dark:text-gray-200">{{ $academic_infos->lastItem() ?? 0 }}</span>
                    dari <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $academic_infos->total() }}</span>
                    Info Akademik
                </div>

                <!-- Tombol Navigasi Halaman -->
                <div class="flex flex-wrap items-center justify-center gap-1">
                    <!-- Tombol Sebelumnya -->
                    @if ($academic_infos->onFirstPage())
                        <span
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 text-gray-400 dark:text-gray-500 cursor-not-allowed">
                            Sebelumnya
                        </span>
                    @else
                        <a href="{{ $academic_infos->previousPageUrl() }}"
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                            Sebelumnya
                        </a>
                    @endif

                    <!-- Nomor Halaman (Ringkas dengan Elipsis) -->
                    @php
                        $currentPage = $academic_infos->currentPage();
                        $lastPage = $academic_infos->lastPage();
                        $start = max(1, $currentPage - 1);
                        $end = min($lastPage, $currentPage + 1);
                    @endphp

                    @if ($start > 1)
                        <a href="{{ $academic_infos->url(1) }}"
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                            1
                        </a>
                        @if ($start > 2)
                            <span class="px-1.5 py-1 text-gray-400 dark:text-gray-500">...</span>
                        @endif
                    @endif

                    @for ($page = $start; $page <= $end; $page++)
                        @if ($page == $currentPage)
                            <span class="px-2.5 py-1 rounded bg-red-900 text-white font-semibold">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $academic_infos->url($page) }}"
                                class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if ($end < $lastPage)
                        @if ($end < $lastPage - 1)
                            <span class="px-1.5 py-1 text-gray-400 dark:text-gray-500">...</span>
                        @endif
                        <a href="{{ $academic_infos->url($lastPage) }}"
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                            {{ $lastPage }}
                        </a>
                    @endif

                    <!-- Tombol Selanjutnya -->
                    @if ($academic_infos->hasMorePages())
                        <a href="{{ $academic_infos->nextPageUrl() }}"
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                            Selanjutnya
                        </a>
                    @else
                        <span
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 text-gray-400 dark:text-gray-500 cursor-not-allowed">
                            Selanjutnya
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <template x-teleport="body">
            <div x-show="openDeleteModal" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
                style="display: none;">

                <div @click.away="openDeleteModal = false"
                    class="bg-white dark:bg-gray-800 rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-gray-100 dark:border-gray-700 space-y-4">

                    <div
                        class="size-12 rounded-full bg-red-100 dark:bg-red-950/50 text-red-600 dark:text-red-400 flex items-center justify-center mx-auto">
                        <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <div class="text-center space-y-1">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Hapus info akademik ini?</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Anda yakin ingin menghapus data ini <span
                                class="font-semibold text-gray-800 dark:text-gray-200" x-text="infoName"></span>?
                            Aksi ini tidak bisa dibatalkan.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" @click="openDeleteModal = false"
                            class="flex-1 py-2 px-4 text-xs font-semibold text-gray-600 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition">
                            Batal
                        </button>

                        <form :action="deleteUrl" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full py-2 px-4 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-sm transition">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-admin-layout>
