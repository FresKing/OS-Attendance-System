@extends('layouts.admin')

@section('title', 'Detail Absensi')
@section('page-eyebrow', 'Laporan')
@section('page-title', 'Detail Absensi')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Detail absensi</h2>
        <p class="page-subtitle">Catatan kehadiran {{ $attendance->employee?->name ?? 'karyawan' }} pada {{ $attendance->attendance_date->translatedFormat('l, d F Y') }}.</p>
    </div>
    <a href="{{ route('admin.attendances.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
        Kembali ke riwayat
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-panel h-100">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title">Informasi karyawan</h3>
                    <p class="panel-subtitle">Identitas dan penempatan</p>
                </div>
                <span class="badge-soft badge-soft-{{ $attendance->status_color }}">{{ $attendance->status_label }}</span>
            </div>
            <div class="panel-body">
                <div class="cell-person mb-3">
                    <span class="avatar" style="width: 48px; height: 48px;">{{ $attendance->employee?->initials ?? '—' }}</span>
                    <div>
                        <div class="cell-person-name" style="font-size: 15px;">{{ $attendance->employee?->name ?? 'Karyawan dihapus' }}</div>
                        <div class="cell-person-meta">{{ $attendance->employee?->employee_id ?? '—' }}</div>
                    </div>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">ID absensi</span>
                        <span class="detail-value">#{{ $attendance->id }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Tanggal</span>
                        <span class="detail-value">{{ $attendance->attendance_date->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Site</span>
                        <span class="detail-value">{{ $attendance->employee?->site?->name ?? '—' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Status site</span>
                        <span class="detail-value">{{ $attendance->employee?->site?->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top">
                    <span class="detail-label">Alamat site</span>
                    <span class="text-muted-sm">{{ $attendance->employee?->site?->address ?: 'Alamat belum diisi' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-panel h-100">
            <div class="panel-head">
                <div>
                    <h3 class="panel-title">Rekap kehadiran</h3>
                    <p class="panel-subtitle">Waktu tercatat otomatis oleh server</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="attendance-status-grid" style="margin: 0 0 18px;">
                    <div class="status-tile">
                        <div class="status-tile-label">Jam masuk</div>
                        <div class="status-tile-value {{ $attendance->check_in ? '' : 'is-empty' }}">
                            {{ $attendance->check_in?->format('H:i') ?? '—' }}
                        </div>
                    </div>
                    <div class="status-tile">
                        <div class="status-tile-label">Jam pulang</div>
                        <div class="status-tile-value {{ $attendance->check_out ? '' : 'is-empty' }}">
                            {{ $attendance->check_out?->format('H:i') ?? '—' }}
                        </div>
                    </div>
                    <div class="status-tile">
                        <div class="status-tile-label">Durasi kerja</div>
                        <div class="status-tile-value {{ $attendance->check_in && $attendance->check_out ? '' : 'is-empty' }}">
                            {{ $attendance->check_in && $attendance->check_out ? $attendance->check_in->diff($attendance->check_out)->format('%h jam %i mnt') : '—' }}
                        </div>
                    </div>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">Absen masuk</span>
                        <span class="detail-value">
                            {{ $attendance->check_in?->translatedFormat('d M Y, H:i') ?? 'Belum tercatat' }} WIB
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Absen pulang</span>
                        <span class="detail-value">
                            {{ $attendance->check_out?->translatedFormat('d M Y, H:i') ?? 'Belum tercatat' }} WIB
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Dibuat pada</span>
                        <span class="detail-value">{{ $attendance->created_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Terakhir diperbarui</span>
                        <span class="detail-value">{{ $attendance->updated_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                    </div>
                </div>

                <div class="alert-os alert-os-info mt-3 mb-0" role="note">
                    <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                    <div>Absensi hanya dapat dilakukan satu kali masuk dan satu kali pulang setiap hari. Data ini tidak dapat diubah dari halaman publik.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
