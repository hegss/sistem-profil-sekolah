<x-admin-layout>
    <!-- Wrapper Utama (Fit Layar & Scroll Intern untuk Tabel) -->
    <div x-data="{ openDeleteModal: false, deleteUrl: '', referralName: '' }" class="p-6 space-y-4 flex flex-col h-full overflow-hidden">

        <!-- Header Halaman & Form Pencarian + Tombol Tambah -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 shrink-0">
            <div>
                <h1 class="text-xl font-bold text-red-900 dark:text-white">Kode Referal</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400">Kelola kelas, kode, dan status referal.</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Form Pencarian -->
                <form action="{{ route('referrals.index') }}" method="get" class="relative flex-1 md:w-64">
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Cari kelas atau kode referal..."
                        class="w-full text-xs pl-9 pr-8 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-800 dark:text-white focus:outline-none focus:border-red-900 dark:focus:border-amber-400">

                    <!-- Icon Search -->
                    <x-search-icon class="size-4 absolute left-3 top-2.5 text-gray-400" />

                    <!-- Tombol Reset Search (Muncul jika ada keyword) -->
                    @if (request('search'))
                        <a href="{{ route('referrals.index') }}"
                            class="absolute right-2.5 top-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                            title="Clear search">
                            <x-clear-icon class="size-4" />
                        </a>
                    @endif
                </form>

                <!-- Tomboh tambah referral -->
                <a href="{{ route('referrals.create') }}"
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
                    <thead
                        class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold sticky top-0 border-b border-gray-100 dark:border-gray-700 z-10">
                        <tr>
                            <th class="py-3.5 px-4 w-16 text-center">No</th>
                            <th class="py-3.5 px-4">Kelas</th>
                            <th class="py-3.5 px-4">Shift</th>
                            <th class="py-3.5 px-4">Kode Referal</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-4 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60 text-gray-700 dark:text-gray-200">
                        @forelse ($referrals as $referral)
                            <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-700/40 transition">
                                <td class="py-3 px-4 text-center font-mono text-gray-400">{{ $loop->iteration }}</td>
                                <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">{{ $referral->class }}
                                </td>
                                <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">
                                    @if ($referral->shift === 'P')
                                        Pagi
                                    @elseif ($referral->shift === 'S')
                                        Siang
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="font-mono text-xs font-bold px-2.5 py-1 rounded-md bg-gray-100 dark:bg-gray-700 text-red-900 dark:text-amber-400 border border-gray-200 dark:border-gray-600">
                                        {{ $referral->reff_code }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if ($referral->is_active)
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300">
                                            Not Active
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('referrals.edit', $referral->id) }}"
                                            class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40 transition"
                                            title="Edit Code">
                                            <x-edit-icon class="size-4" />
                                        </a>
                                        <button type="button"
                                            @click="openDeleteModal = true; deleteUrl = '{{ route('referrals.destroy', $referral->id) }}'; reff_code = '{{ addslashes($referral->reff_code) }}'"
                                            class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 transition"
                                            title="Delete Code">
                                            <x-trash-icon class="size-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">
                                    @if (request('search'))
                                        Tidak ada kode referal yang cocok dengan "<span
                                            class="font-semibold">{{ request('search') }}</span>".
                                    @else
                                        Belum ada data kode referal. Silahkan tambahkan kode referal baru.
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
                        class="font-semibold text-gray-700 dark:text-gray-200">{{ $referrals->firstItem() ?? 0 }}</span>
                    - <span
                        class="font-semibold text-gray-700 dark:text-gray-200">{{ $referrals->lastItem() ?? 0 }}</span>
                    dari <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $referrals->total() }}</span>
                    Referal
                </div>

                <!-- Tombol Navigasi Halaman -->
                <div class="flex flex-wrap items-center justify-center gap-1">
                    <!-- Tombol Sebelumnya -->
                    @if ($referrals->onFirstPage())
                        <span
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 text-gray-400 dark:text-gray-500 cursor-not-allowed">
                            Sebelumnya
                        </span>
                    @else
                        <a href="{{ $referrals->previousPageUrl() }}"
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                            Sebelumnya
                        </a>
                    @endif

                    <!-- Nomor Halaman (Ringkas dengan Elipsis) -->
                    @php
                        $currentPage = $referrals->currentPage();
                        $lastPage = $referrals->lastPage();
                        $start = max(1, $currentPage - 1);
                        $end = min($lastPage, $currentPage + 1);
                    @endphp

                    @if ($start > 1)
                        <a href="{{ $referrals->url(1) }}"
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
                            <a href="{{ $referrals->url($page) }}"
                                class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if ($end < $lastPage)
                        @if ($end < $lastPage - 1)
                            <span class="px-1.5 py-1 text-gray-400 dark:text-gray-500">...</span>
                        @endif
                        <a href="{{ $referrals->url($lastPage) }}"
                            class="px-2.5 py-1 rounded border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 transition">
                            {{ $lastPage }}
                        </a>
                    @endif

                    <!-- Tombol Selanjutnya -->
                    @if ($referrals->hasMorePages())
                        <a href="{{ $referrals->nextPageUrl() }}"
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
                class="fixed min-h-full inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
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
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Hapus referal ini?</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Anda yakin ingin menghapus data ini <span
                                class="font-semibold text-gray-800 dark:text-gray-200" x-text="referralName"></span>?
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
