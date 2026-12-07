@extends('layouts.admin')

@section('title', 'Riwayat Absensi')
@section('page-eyebrow', 'Laporan')
@section('page-title', 'Riwayat Absensi')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Riwayat absensi</h2>
        <p class="page-subtitle">Telusuri catatan kehadiran seluruh karyawan berdasarkan tanggal dan site.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
        Kembali ke dashboard
    </a>
</div>

<div class="card-panel">
    <div class="panel-head">
        <div>
            <h3 class="panel-title">Filter data</h3>
            <p class="panel-subtitle">Kosongkan filter untuk menampilkan seluruh riwayat absensi.</p>
        </div>
    </div>
    <div class="panel-body">
        <form method="GET" action="{{ route('admin.attendances.index') }}">
            <div class="filter-grid">
                <div>
                    <label for="start_date" class="form-label">Tanggal mulai</label>
                    <input type="date" name="start_date" id="start_date" class="form-control"
                           value="{{ $filters['start_date'] ?? '' }}">
                </div>
                <div>
                    <label for="end_date" class="form-label">Tanggal akhir</label>
                    <input type="date" name="end_date" id="end_date" class="form-control"
                           value="{{ $filters['end_date'] ?? '' }}">
                </div>
                <div>
                    <label for="site_id" class="form-label">Site</label>
                    <select name="site_id" id="site_id" class="form-select">
                        <option value="">Semua site</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" @selected((string) ($filters['site_id'] ?? '') === (string) $site->id)>
                                {{ $site->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                        Terapkan
                    </button>
                    <a href="{{ route('admin.attendances.index') }}" class="btn btn-soft">
                        <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card-panel">
    <div class="panel-head">
        <div>
            <h3 class="panel-title">Daftar absensi</h3>
            <p class="panel-subtitle">
                {{ $attendances->total() }} catatan ditemukan
                @if (($filters['start_date'] ?? null) || ($filters['end_date'] ?? null) || ($filters['site_id'] ?? null))
                    · filter aktif
                @endif
            </p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-os">
            <thead>
                <tr>
                    <th scope="col">Karyawan</th>
                    <th scope="col">Site</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Jam masuk</th>
                    <th scope="col">Jam pulang</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $attendance)
                    <tr>
                        <td>
                            <div class="cell-person">
                                <span class="avatar">{{ $attendance->employee?->initials ?? '—' }}</span>
                                <div>
                                    <div class="cell-person-name">{{ $attendance->employee?->name ?? 'Karyawan dihapus' }}</div>
                                    <div class="cell-person-meta">{{ $attendance->employee?->employee_id ?? '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $attendance->employee?->site?->name ?? '—' }}</td>
                        <td class="text-nowrap">{{ $attendance->attendance_date->translatedFormat('d M Y') }}</td>
                        <td class="cell-time">{{ $attendance->check_in?->format('H:i') ?? '—' }}</td>
                        <td class="cell-time">{{ $attendance->check_out?->format('H:i') ?? '—' }}</td>
                        <td>
                            <span class="badge-soft badge-soft-{{ $attendance->status_color }}">
                                {{ $attendance->status_label }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.attendances.show', $attendance) }}"
                               class="btn btn-soft btn-icon" title="Lihat detail" aria-label="Lihat detail absensi">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <span class="empty-icon"><i class="bi bi-clipboard-x" aria-hidden="true"></i></span>
                                <h3>Tidak ada data absensi</h3>
                                <p>Belum ada catatan yang cocok dengan filter yang dipilih.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($attendances->hasPages())
        <div class="page-footer">
            <span class="page-footer-note">
                Menampilkan {{ $attendances->firstItem() }}–{{ $attendances->lastItem() }} dari {{ $attendances->total() }} catatan
            </span>
            {{ $attendances->links() }}
        </div>
    @endif
</div>
@endsection
