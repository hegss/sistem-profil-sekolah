<x-admin-layout>
    <!-- Dashboard Page -->
    <div class="p-4 space-y-4 bg-gray-50 dark:bg-gray-900 min-h-screen">

        <!-- 1. STAT CARDS GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Total Siswa -->
            <div
                class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Jumlah Siswa</p>
                    <h3 class="text-2xl font-bold text-blue-950 dark:text-gray-100 mt-1">
                        {{ number_format($activeStudents) }}</h3>
                </div>
                <div class="p-3 bg-blue-100 dark:bg-blue-950/60 rounded-xl text-blue-600 dark:text-blue-400">
                    <x-students-icon class="size-6" />
                </div>
            </div>

            <!-- Total Guru -->
            <div
                class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Jumlah Guru</p>
                    <h3 class="text-2xl font-bold text-blue-950 dark:text-gray-100 mt-1">
                        {{ number_format($activeTeacher) }}</h3>
                </div>
                <div
                    class="p-3 bg-emerald-100 dark:bg-emerald-950/60 rounded-xl text-emerald-600 dark:text-emerald-400">
                    <x-teachers-icon class="size-6" />
                </div>
            </div>

            <!-- Total Fasilitas -->
            <div
                class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Fasilitas</p>
                    <h3 class="text-2xl font-bold text-blue-950 dark:text-gray-100 mt-1">
                        {{ number_format($totalFacilities) }}</h3>
                </div>
                <div class="p-3 bg-amber-100 dark:bg-amber-950/60 rounded-xl text-amber-600 dark:text-amber-400">
                    <x-facilities-icon class="size-6" />
                </div>
            </div>

            <!-- Kegiatan Aktif -->
            <div
                class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Ektrakurikuler</p>
                    <h3 class="text-2xl font-bold text-blue-950 dark:text-gray-100 mt-1">
                        {{ number_format($totalExtracurricular) }}</h3>
                </div>
                <div class="p-3 bg-purple-100 dark:bg-purple-950/60 rounded-xl text-purple-600 dark:text-purple-400">
                    <x-activities-icon class="size-6" />
                </div>
            </div>

        </div>

        <!-- 2. GRAFIK PENGUNJUNG & RINGKASAN AKTIVITAS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Area Grafik (2 Kolom) -->
            <div
                class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-semibold text-red-900 dark:text-gray-100">Statistik Pengunjung</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Jumlah pengunjung website perbulan
                            ({{ $currentYear ?? date('Y') }})</p>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-900 dark:bg-amber-950/60 dark:text-amber-300">
                        Total: {{ array_sum($visitorData ?? []) }} Pengunjung
                    </span>
                </div>
                <div class="relative w-full h-72">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>

            <!-- Log Aktivitas Admin (1 Kolom) -->
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                <h3 class="text-base font-semibold text-blue-950 dark:text-gray-100 mb-1">Riwayat Aktivitas</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Riwayat perubahan data oleh admin</p>

                <div class="max-h-[290px] overflow-y-auto pr-2 space-y-3 custom-scrollbar flex-1">
                    @forelse ($recentActivities as $activity)
                        <div class="flex items-start gap-3 p-2.5 rounded-xl bg-gray-50 dark:bg-gray-700/30 transition">

                            <!-- Icon Sesuai Aksi (Created / Updated / Deleted) -->
                            @if ($activity->event === 'created')
                                <div
                                    class="p-2 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 shrink-0">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                            @elseif ($activity->event === 'updated')
                                <div
                                    class="p-2 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 shrink-0">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                            @elseif ($activity->event === 'deleted')
                                <div
                                    class="p-2 rounded-lg bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 shrink-0">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Detail Deskripsi Log -->
                            <div class="flex flex-col flex-1 min-w-0">
                                <span class="text-xs font-bold text-gray-800 dark:text-gray-200 truncate">
                                    {{ $activity->description }}
                                </span>
                                <span class="text-[11px] text-gray-400 truncate">
                                    By: <span
                                        class="font-semibold text-gray-600 dark:text-gray-300">{{ $activity->causer->name ?? 'Sistem' }}</span>
                                    @if ($activity->subject)
                                        — "{{ $activity->subject->name ?? ($activity->subject->nama_lengkap ?? '') }}"
                                    @endif
                                </span>
                                <span class="text-[10px] text-gray-400 mt-0.5">
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                            </div>

                        </div>
                    @empty
                        <p class="text-center text-xs text-gray-400 py-4">Belum ada riwayat aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ctx = document.getElementById('visitorChart').getContext('2d');
                const isDark = document.documentElement.classList.contains('dark');
                const visitorSeries = @json($visitorData ?? array_fill(0, 12, 0));

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                            'Des'
                        ],
                        datasets: [{
                            label: 'Jumlah Pengunjung',
                            data: visitorSeries,
                            borderColor: '#82181a',
                            backgroundColor: 'rgba(130, 24, 26, 0.15)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    color: isDark ? '#9ca3af' : '#6b7280'
                                },
                                grid: {
                                    color: isDark ? '#374151' : '#f3f4f6'
                                }
                            },
                            x: {
                                ticks: {
                                    color: isDark ? '#9ca3af' : '#6b7280'
                                },
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-admin-layout>
