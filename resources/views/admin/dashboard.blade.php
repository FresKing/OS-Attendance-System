@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-eyebrow', 'Administrator')
@section('page-title', 'Dashboard')

@section('content')
@php
    $activeSites = $siteSummary->where('is_active', true)->count();
    $attendanceRate = $totalEmployees > 0 ? (int) round($checkedIn / $totalEmployees * 100) : 0;
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Ringkasan kehadiran</h2>
        <p class="page-subtitle">
            Pantau kehadiran karyawan outsourcing hari ini, {{ today()->translatedFormat('l, d F Y') }}.
            Semua waktu mengikuti zona Asia/Jakarta.
        </p>
    </div>
    <a href="{{ route('admin.attendances.index') }}" class="btn btn-soft">
        <i class="bi bi-clock-history me-1" aria-hidden="true"></i>
        Lihat riwayat lengkap
    </a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon stat-icon-blue"><i class="bi bi-people" aria-hidden="true"></i></span>
        </div>
        <div>
            <div class="stat-label">Karyawan aktif</div>
            <div class="stat-value">{{ $totalEmployees }}</div>
            <div class="stat-foot"><strong>{{ $activeSites }}</strong> site operasional</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon stat-icon-navy"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
        </div>
        <div>
            <div class="stat-label">Total site</div>
            <div class="stat-value">{{ $totalSites }}</div>
            <div class="stat-foot"><strong>{{ $activeSites }}</strong> site aktif</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon stat-icon-green"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i></span>
        </div>
        <div>
            <div class="stat-label">Sudah absen masuk</div>
            <div class="stat-value">{{ $checkedIn }}</div>
            <div class="stat-foot"><strong>{{ $attendanceRate }}%</strong> dari karyawan aktif</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon stat-icon-blue"><i class="bi bi-box-arrow-right" aria-hidden="true"></i></span>
        </div>
        <div>
            <div class="stat-label">Sudah absen pulang</div>
            <div class="stat-value">{{ $checkedOut }}</div>
            <div class="stat-foot">Dari <strong>{{ $checkedIn }}</strong> karyawan yang masuk</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-icon stat-icon-amber"><i class="bi bi-person-dash" aria-hidden="true"></i></span>
        </div>
        <div>
            <div class="stat-label">Belum absen masuk</div>
            <div class="stat-value">{{ $notCheckedIn }}</div>
            <div class="stat-foot">Belum memiliki catatan masuk hari ini</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="d-flex flex-column gap-3 h-100">
            <div class="card-panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title">Rekap per site</h3>
                        <p class="panel-subtitle">Kehadiran hari ini berdasarkan lokasi penempatan</p>
                    </div>
                    <a href="{{ route('admin.sites.index') }}" class="btn btn-soft btn-sm">
                        Kelola site <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="panel-body">
                    @forelse ($siteSummary as $site)
                        @php $absent = max(0, $site->active_employees_count - $site->checked_in_count); @endphp
                        <a href="{{ route('admin.attendances.index', ['site_id' => $site->id, 'start_date' => today()->toDateString(), 'end_date' => today()->toDateString()]) }}"
                           class="summary-site text-reset">
                            <span class="summary-site-icon"><i class="bi bi-building" aria-hidden="true"></i></span>
                            <span class="min-w-0">
                                <span class="summary-site-name d-block text-truncate">{{ $site->name }}</span>
                                <span class="summary-site-address d-block">{{ $site->address ?: 'Alamat belum diisi' }}</span>
                            </span>
                            <span class="summary-site-stats">
                                <span class="summary-stat">
                                    <span class="summary-stat-value d-block">{{ $site->active_employees_count }}</span>
                                    <span class="summary-stat-label">Karyawan</span>
                                </span>
                                <span class="summary-stat">
                                    <span class="summary-stat-value d-block text-success">{{ $site->checked_in_count }}</span>
                                    <span class="summary-stat-label">Masuk</span>
                                </span>
                                <span class="summary-stat">
                                    <span class="summary-stat-value d-block text-primary">{{ $site->checked_out_count }}</span>
                                    <span class="summary-stat-label">Pulang</span>
                                </span>
                                <span class="summary-stat">
                                    <span class="summary-stat-value d-block text-danger">{{ $absent }}</span>
                                    <span class="summary-stat-label">Belum</span>
                                </span>
                            </span>
                        </a>
                    @empty
                        <div class="empty-state">
                            <span class="empty-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                            <h3>Belum ada site</h3>
                            <p>Tambahkan site terlebih dahulu untuk mulai mengelola kehadiran.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card-panel">
                <div class="panel-head">
                    <div>
                        <h3 class="panel-title">Aksi cepat</h3>
                        <p class="panel-subtitle">Tugas administrasi yang sering digunakan</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="quick-links">
                        <a href="{{ route('admin.employees.create') }}" class="quick-link">
                            <i class="bi bi-person-plus" aria-hidden="true"></i>
                            Tambah karyawan baru
                        </a>
                        <a href="{{ route('admin.sites.create') }}" class="quick-link">
                            <i class="bi bi-plus-square" aria-hidden="true"></i>
                            Tambah site baru
                        </a>
                        <a href="{{ route('admin.attendances.index') }}" class="quick-link">
                            <i class="bi bi-funnel" aria-hidden="true"></i>
                            Filter riwayat absensi
                        </a>
                        <a href="{{ route('attendance.index') }}" target="_blank" rel="noopener" class="quick-link">
                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                            Buka halaman absensi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card-panel h-100">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title">Aktivitas terbaru</h3>
                    <p class="panel-subtitle">Enam catatan absensi terakhir</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table-os table-compact">
                    <thead>
                        <tr>
                            <th scope="col">Karyawan</th>
                            <th scope="col">Masuk</th>
                            <th scope="col">Pulang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentAttendances as $attendance)
                            <tr>
                                <td>
                                    <div class="cell-person">
                                        <span class="avatar">{{ $attendance->employee?->initials ?? '—' }}</span>
                                        <div>
                                            <div class="cell-person-name">{{ $attendance->employee?->name ?? 'Karyawan dihapus' }}</div>
                                            <div class="cell-person-meta">
                                                {{ $attendance->employee?->employee_id }}
                                                · {{ $attendance->attendance_date->translatedFormat('d M') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="cell-time">{{ $attendance->check_in?->format('H:i') ?? '—' }}</td>
                                <td class="cell-time">{{ $attendance->check_out?->format('H:i') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state py-4">
                                        <p>Belum ada catatan absensi.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
