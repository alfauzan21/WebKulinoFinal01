@extends('layouts.admin')

@section('title', 'Dashboard Pengunjung')
@section('header', 'Analitik Pengunjung')

@section('content')
    <!-- Filter Tanggal -->
    <div class="mb-6 rounded-2xl border border-white/5 bg-slate-900/50 p-4">
        <form action="{{ route('admin.visitors.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="start_date" class="block text-xs font-medium text-slate-400">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                    class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-medium text-slate-400">Tanggal Akhir</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                    class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>
            <button type="submit"
                class="rounded-lg bg-indigo-500 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                Filter Data
            </button>
            <a href="{{ route('admin.visitors.export', request()->all()) }}"
                class="rounded-lg border border-slate-600 bg-slate-800 px-4 py-2 text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                Export Excel
            </a>
        </form>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Kartu Total Pengunjung -->
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 shadow-xl shadow-black/20">
            <p class="text-xs font-medium text-slate-400">Total Pengunjung (Periode Ini)</p>
            <h3 class="mt-2 text-3xl font-display font-bold text-white">{{ number_format($totalVisitors) }}</h3>
        </div>

        <!-- Kartu Aktivitas Terakhir -->
        <div
            class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 shadow-xl shadow-black/20 sm:col-span-2 lg:col-span-3">
            <p class="text-xs font-medium text-slate-400">Aktivitas Terakhir</p>
            @if ($latestVisitor)
                <div class="mt-2 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-white">
                            {{ $latestVisitor->ip_address }}
                            <span class="text-slate-500">dari</span>
                            {{ $latestVisitor->city ?: 'Tidak Diketahui' }},
                            {{ $latestVisitor->country ?: 'Tidak Diketahui' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $latestVisitor->device_type }} • {{ $latestVisitor->browser }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-white">{{ $latestVisitor->visited_at->translatedFormat('d M Y, H:i') }}</p>
                        <p class="text-xs text-slate-500">{{ $latestVisitor->visited_at->diffForHumans() }}</p>
                    </div>
                </div>
            @else
                <p class="mt-2 text-sm text-slate-500">Belum ada data pengunjung.</p>
            @endif
        </div>
    </div>

    <!-- Bagian Grafik -->
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <!-- Grafik Area: Pengunjung Seiring Waktu -->
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6 lg:col-span-2">
            <h3 class="mb-4 text-sm font-medium text-slate-300">Tren Pengunjung</h3>
            <div class="relative h-72 w-full">
                <canvas id="visitorsChart"></canvas>
            </div>
        </div>

        <!-- Grafik Pie: Perangkat -->
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6">
            <h3 class="mb-4 text-sm font-medium text-slate-300">Distribusi Perangkat</h3>
            <div class="relative h-64 w-full flex justify-center">
                <canvas id="deviceChart"></canvas>
            </div>
        </div>

        <!-- Grafik Bar: Lokasi -->
        <div class="rounded-2xl border border-white/5 bg-slate-900/50 p-6">
            <h3 class="mb-4 text-sm font-medium text-slate-300">Lokasi Teratas</h3>
            <div class="relative h-64 w-full">
                <canvas id="locationChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pengunjung -->
    <div class="mt-6 rounded-2xl border border-white/5 bg-slate-900/50 p-6">
        <h3 class="mb-4 text-sm font-medium text-slate-300">Riwayat Kunjungan Detail</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-400">
                <thead class="bg-slate-900/50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">IP Address</th>
                        <th class="px-4 py-3 font-medium">Lokasi</th>
                        <th class="px-4 py-3 font-medium">Perangkat / Browser</th>
                        <th class="px-4 py-3 font-medium">Waktu Kunjungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse ($visitorsTable as $visitor)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-4 py-3 font-medium text-white">{{ $visitor->ip_address }}</td>
                            <td class="px-4 py-3">
                                {{ $visitor->city ?: '-' }}, {{ $visitor->country ?: '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center rounded-md bg-indigo-400/10 px-2 py-1 text-xs font-medium text-indigo-400 ring-1 ring-inset ring-indigo-400/20">
                                    {{ ucfirst($visitor->device_type) }}
                                </span>
                                <span class="ml-2">{{ $visitor->browser }}</span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $visitor->visited_at->translatedFormat('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                Belum ada data kunjungan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $visitorsTable->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Konfigurasi Chart
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = '#1e293b';

        // 1. Grafik Tren Pengunjung (Line)
        const visitorsCtx = document.getElementById('visitorsChart').getContext('2d');
        const visitorsData = @json($visitorsOverTime);

        new Chart(visitorsCtx, {
            type: 'line',
            data: {
                labels: visitorsData.map(item => item.date),
                datasets: [{
                    label: 'Pengunjung',
                    data: visitorsData.map(item => item.count),
                    borderColor: '#6366f1', // Indigo 500
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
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
                        grid: {
                            borderDash: [2, 4]
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // 2. Grafik Perangkat (Doughnut)
        const deviceCtx = document.getElementById('deviceChart').getContext('2d');
        const deviceData = @json($deviceStats);

        new Chart(deviceCtx, {
            type: 'doughnut',
            data: {
                labels: deviceData.map(item => item.device_type),
                datasets: [{
                    data: deviceData.map(item => item.count),
                    backgroundColor: [
                        '#818cf8', // Indigo 400
                        '#34d399', // Emerald 400
                        '#f472b6', // Pink 400
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // 3. Grafik Lokasi (Bar)
        const locationCtx = document.getElementById('locationChart').getContext('2d');
        const locationData = @json($locationStats);

        new Chart(locationCtx, {
            type: 'bar',
            data: {
                labels: locationData.map(item => item.country || 'Tidak Diketahui'),
                datasets: [{
                    label: 'Pengunjung',
                    data: locationData.map(item => item.count),
                    backgroundColor: '#38bdf8', // Sky 400
                    borderRadius: 4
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
                        grid: {
                            borderDash: [2, 4]
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endpush
