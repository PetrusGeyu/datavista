@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <section class="page-head">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1>Data Mahasiswa</h1>
        </div>
        <a class="button primary" href="{{ route('mahasiswa.create') }}">
            <span aria-hidden="true">+</span>
            Tambah Mahasiswa
        </a>
    </section>

    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    <section class="stat-grid" aria-label="Ringkasan mahasiswa">
        <article class="stat-card">
            <span class="stat-label">Total Mahasiswa</span>
            <strong>{{ number_format($summary['total']) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">Status Aktif</span>
            <strong>{{ number_format($summary['aktif']) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">Lulus</span>
            <strong>{{ number_format($summary['lulus']) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">Rata-rata IPK</span>
            <strong>{{ $summary['avg_ipk'] === null ? '-' : number_format((float) $summary['avg_ipk'], 2) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">Program Studi</span>
            <strong>{{ number_format($summary['prodi_count']) }}</strong>
        </article>
    </section>

    <section class="chart-grid" aria-label="Visualisasi data mahasiswa">
        <article class="panel chart-panel">
            <div class="panel-head compact">
                <h2>Mahasiswa per Prodi</h2>
            </div>
            <div class="chart-box">
                <canvas id="chartProdi"></canvas>
            </div>
        </article>
        <article class="panel chart-panel">
            <div class="panel-head compact">
                <h2>Mahasiswa per Angkatan</h2>
            </div>
            <div class="chart-box">
                <canvas id="chartAngkatan"></canvas>
            </div>
        </article>
        <article class="panel chart-panel">
            <div class="panel-head compact">
                <h2>Jenis Kelamin</h2>
            </div>
            <div class="chart-box">
                <canvas id="chartGender"></canvas>
            </div>
        </article>
        <article class="panel chart-panel">
            <div class="panel-head compact">
                <h2>Status Mahasiswa</h2>
            </div>
            <div class="chart-box">
                <canvas id="chartStatus"></canvas>
            </div>
        </article>
        <article class="panel chart-panel wide-chart">
            <div class="panel-head compact">
                <h2>Rata-rata IPK per Prodi</h2>
            </div>
            <div class="chart-box">
                <canvas id="chartIpkProdi"></canvas>
            </div>
        </article>
    </section>

    <section class="dashboard-grid">
        <div class="panel wide">
            <div class="panel-head">
                <h2>Daftar Mahasiswa</h2>
                <form class="filters" action="{{ route('dashboard') }}" method="GET">
                    <label>
                        <span>Smart Search</span>
                        <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="NIM, nama, prodi, bio, motivasi">
                    </label>
                    <label>
                        <span>Status</span>
                        <select name="status">
                            <option value="">Semua</option>
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span>Prodi</span>
                        <select name="prodi">
                            <option value="">Semua</option>
                            @foreach ($prodiOptions as $option)
                                <option value="{{ $option }}" @selected($filters['prodi'] === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button secondary" type="submit">Terapkan</button>
                    @if ($filters['search'] || $filters['status'] || $filters['prodi'])
                        <a class="button ghost" href="{{ route('dashboard') }}">Reset</a>
                    @endif
                </form>
            </div>

            @if ($filters['search'])
                <div class="search-summary">
                    <strong>{{ $mahasiswas->total() }}</strong>
                    <span>hasil untuk "{{ $filters['search'] }}"</span>
                </div>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Angkatan</th>
                            <th>Semester</th>
                            <th>IPK</th>
                            <th>Status</th>
                            <th>Bio/Motivasi</th>
                            @if ($filters['search'])
                                <th>Relevansi</th>
                            @endif
                            <th class="actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswas as $mahasiswa)
                            @php
                                $badgeClass = match ($mahasiswa->status) {
                                    'Aktif' => 'badge success',
                                    'Cuti' => 'badge warning',
                                    'Lulus' => 'badge info',
                                    'DO' => 'badge danger',
                                    default => 'badge',
                                };
                            @endphp
                            <tr>
                                <td class="mono">{{ $mahasiswa->nim }}</td>
                                <td>
                                    <strong>{{ $mahasiswa->nama }}</strong>
                                    <span class="subtext">{{ $mahasiswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </td>
                                <td>{{ $mahasiswa->prodi }}</td>
                                <td>{{ $mahasiswa->angkatan }}</td>
                                <td>{{ $mahasiswa->semester }}</td>
                                <td>{{ $mahasiswa->ipk ?? '-' }}</td>
                                <td><span class="{{ $badgeClass }}">{{ $mahasiswa->status }}</span></td>
                                <td class="text-preview">
                                    <strong>{{ \Illuminate\Support\Str::limit($mahasiswa->bio ?: '-', 70) }}</strong>
                                    <span class="subtext">{{ \Illuminate\Support\Str::limit($mahasiswa->motivasi ?: '-', 70) }}</span>
                                </td>
                                @if ($filters['search'])
                                    <td>
                                        <strong>{{ number_format((float) ($mahasiswa->smart_score ?? 0), 2) }}</strong>
                                        <span class="subtext">{{ $mahasiswa->smart_source ?? 'Data' }}</span>
                                    </td>
                                @endif
                                <td>
                                    <div class="row-actions">
                                        <a class="icon-button" href="{{ route('mahasiswa.show', $mahasiswa) }}" title="Lihat detail" aria-label="Lihat detail {{ $mahasiswa->nama }}">Lihat</a>
                                        <a class="icon-button" href="{{ route('mahasiswa.edit', $mahasiswa) }}" title="Ubah data" aria-label="Ubah data {{ $mahasiswa->nama }}">Ubah</a>
                                        <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" onsubmit="return confirm('Hapus data {{ $mahasiswa->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-button danger" type="submit" title="Hapus data" aria-label="Hapus data {{ $mahasiswa->nama }}">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $filters['search'] ? 10 : 9 }}">
                                    <div class="empty-state">
                                        <strong>Belum ada data mahasiswa.</strong>
                                        <a class="button primary" href="{{ route('mahasiswa.create') }}">Tambah Data</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($mahasiswas->hasPages())
                <nav class="pagination" aria-label="Navigasi halaman">
                    @if ($mahasiswas->onFirstPage())
                        <span class="page-link disabled">Sebelumnya</span>
                    @else
                        <a class="page-link" href="{{ $mahasiswas->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span class="page-meta">Halaman {{ $mahasiswas->currentPage() }} dari {{ $mahasiswas->lastPage() }}</span>

                    @if ($mahasiswas->hasMorePages())
                        <a class="page-link" href="{{ $mahasiswas->nextPageUrl() }}">Berikutnya</a>
                    @else
                        <span class="page-link disabled">Berikutnya</span>
                    @endif
                </nav>
            @endif
        </div>

        <aside class="panel">
            <div class="panel-head compact">
                <h2>Status</h2>
            </div>
            <div class="status-list">
                @forelse ($statusOptions as $status)
                    <div class="status-row">
                        <span>{{ $status }}</span>
                        <strong>{{ number_format($statusCounts[$status] ?? 0) }}</strong>
                    </div>
                @empty
                    <p class="muted">Belum ada status.</p>
                @endforelse
            </div>
        </aside>

        <aside class="panel">
            <div class="panel-head compact">
                <h2>Data Terbaru</h2>
            </div>
            <div class="recent-list">
                @forelse ($latestMahasiswas as $item)
                    <a href="{{ route('mahasiswa.show', $item) }}">
                        <strong>{{ $item->nama }}</strong>
                        <span>{{ $item->nim }} - {{ $item->prodi }}</span>
                    </a>
                @empty
                    <p class="muted">Belum ada data terbaru.</p>
                @endforelse
            </div>
        </aside>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.Chart) {
                return;
            }

            const colors = ['#0f766e', '#2563eb', '#b45309', '#dc2626', '#64746a', '#14b8a6', '#7c3aed'];
            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#eef2f7'
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#eef2f7'
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    }
                }
            };

            function barOptions(horizontal, max) {
                return {
                    ...baseOptions,
                    indexAxis: horizontal ? 'y' : 'x',
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: horizontal ? max : undefined,
                            grid: {
                                color: '#eef2f7'
                            },
                            ticks: {
                                color: '#6b7280',
                                precision: 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: horizontal ? undefined : max,
                            grid: {
                                color: horizontal ? 'transparent' : '#eef2f7'
                            },
                            ticks: {
                                color: '#6b7280',
                                autoSkip: false,
                                maxRotation: horizontal ? 0 : 45,
                                minRotation: horizontal ? 0 : 0,
                                precision: 0
                            }
                        }
                    }
                };
            }

            const doughnutOptions = {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            color: '#6b7280',
                            usePointStyle: true
                        }
                    }
                }
            };

            function renderChart(id, type, labels, data, label, options) {
                const canvas = document.getElementById(id);

                if (!canvas) {
                    return;
                }

                new Chart(canvas, {
                    type: type,
                    data: {
                        labels: labels,
                        datasets: [{
                            label: label,
                            data: data,
                            backgroundColor: type === 'doughnut' ? colors : colors[0],
                            borderColor: type === 'doughnut' ? '#ffffff' : colors[0],
                            borderWidth: type === 'doughnut' ? 2 : 1,
                            borderRadius: type === 'bar' ? 6 : 0
                        }]
                    },
                    options: options || baseOptions
                });
            }

            renderChart('chartProdi', 'bar', @json($charts['prodi']['labels']), @json($charts['prodi']['data']), 'Jumlah mahasiswa', barOptions(true));
            renderChart('chartAngkatan', 'bar', @json($charts['angkatan']['labels']), @json($charts['angkatan']['data']), 'Jumlah mahasiswa', barOptions(false));
            renderChart('chartGender', 'doughnut', @json($charts['gender']['labels']), @json($charts['gender']['data']), 'Jenis kelamin', doughnutOptions);
            renderChart('chartStatus', 'doughnut', @json($charts['status']['labels']), @json($charts['status']['data']), 'Status mahasiswa', doughnutOptions);
            renderChart('chartIpkProdi', 'bar', @json($charts['avg_ipk_prodi']['labels']), @json($charts['avg_ipk_prodi']['data']), 'Rata-rata IPK', barOptions(true, 4));
        });
    </script>
@endpush
