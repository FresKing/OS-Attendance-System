@extends('layouts.public')

@section('title', 'Absensi Karyawan')

@section('content')
@php
    $attendance = $selectedAttendance;
    $canAttend = $selectedCanAttend;
    $checkIn = $attendance?->check_in;
    $checkOut = $attendance?->check_out;
    $statusLabel = match (true) {
        $selected === null => 'Menunggu',
        $checkIn !== null && $checkOut !== null => 'Selesai',
        $checkIn !== null => 'Sudah Masuk',
        ! $canAttend => 'Tidak Aktif',
        default => 'Belum Absen',
    };
    $statusColor = match (true) {
        $selected === null => 'secondary',
        $checkIn !== null && $checkOut !== null => 'success',
        $checkIn !== null => 'warning',
        ! $canAttend => 'danger',
        default => 'secondary',
    };
    $initials = $selected
        ? collect(explode(' ', $selected->name))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('')
        : '—';
@endphp

<div class="attendance-shell">
    <aside class="attendance-aside">
        <a href="{{ route('attendance.index') }}" class="sidebar-brand text-decoration-none">
            <span class="brand-mark" aria-hidden="true">OS</span>
            <span>
                <span class="brand-name d-block">OS Attendance</span>
                <span class="brand-sub">Outsourcing Workforce</span>
            </span>
        </a>

        <div class="attendance-clock">
            <div class="attendance-clock-label">Waktu server</div>
            <div class="attendance-clock-time">
                <span id="live-clock">{{ now()->format('H:i') }}</span><small>WIB</small>
            </div>
            <div class="attendance-clock-date" id="live-date">{{ today()->translatedFormat('l, d F Y') }}</div>
        </div>

        <div class="attendance-aside-copy">
            <h2 class="attendance-aside-title">Absensi harian yang tertib, tanpa catatan ganda.</h2>
            <p class="attendance-aside-text">
                Setiap kehadiran tercatat otomatis menggunakan waktu server dan terhubung langsung
                dengan site penempatan Anda.
            </p>
        </div>

        <div class="attendance-aside-foot">
            <i class="bi bi-shield-check" aria-hidden="true"></i>
            <span>Data absensi tervalidasi di server</span>
        </div>
    </aside>

    <div class="attendance-panel">
        <div class="attendance-panel-head">
            <div>
                <h1 class="attendance-title">Catat kehadiran</h1>
                <p class="attendance-subtitle">Pilih nama Anda, lalu tekan tombol absen.</p>
            </div>
            <span class="date-badge">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                {{ today()->translatedFormat('d M Y') }}
            </span>
        </div>

        <div id="attendance-alerts">
            @include('partials.flash')
        </div>

        @if ($employees->isEmpty())
            <div class="alert-os alert-os-warning" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <div>Belum ada karyawan aktif yang terdaftar. Hubungi administrator untuk informasi lebih lanjut.</div>
            </div>
        @endif

        <form id="attendance-form" method="POST" action="{{ route('attendance.check-in') }}"
              data-status-url="{{ route('attendance.status', ['employee' => '__employee__']) }}">
            @csrf

            <label for="employee_id" class="attendance-label">Nama karyawan</label>
            <select name="employee_id" id="employee_id" class="form-select form-select-lg" required
                    {{ $employees->isEmpty() ? 'disabled' : '' }}>
                <option value="">Pilih nama sesuai ID karyawan…</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((string) old('employee_id', $selected?->id) === (string) $employee->id)>
                        {{ $employee->employee_id }} · {{ $employee->name }}
                    </option>
                @endforeach
            </select>
            <div class="form-text mt-2">Belum menemukan nama Anda? Hubungi administrator site.</div>

            <div class="employee-info {{ $selected ? '' : 'is-empty' }}" data-employee-info>
                <div class="employee-info-avatar" data-employee-avatar>{{ $initials }}</div>
                <div class="min-w-0">
                    <div class="employee-info-name" data-employee-name>
                        {{ $selected?->name ?? 'Belum ada karyawan dipilih' }}
                    </div>
                    <div class="employee-info-meta" data-employee-meta>
                        {{ $selected ? $selected->employee_id : 'ID karyawan akan tampil di sini' }}
                    </div>
                </div>
                <div class="employee-info-site">
                    <div data-employee-site>{{ $selected?->site?->name ?? 'Site penempatan' }}</div>
                    <div class="fw-normal text-muted" data-employee-address>
                        {{ $selected?->site?->address ?? 'Pilih karyawan untuk melihat site' }}
                    </div>
                </div>
            </div>

            <div class="attendance-status-grid">
                <div class="status-tile">
                    <div class="status-tile-label">Jam Masuk</div>
                    <div class="status-tile-value {{ $checkIn ? '' : 'is-empty' }}" data-check-in>
                        {{ $checkIn?->format('H:i') ?? '—' }}
                    </div>
                </div>
                <div class="status-tile">
                    <div class="status-tile-label">Jam Pulang</div>
                    <div class="status-tile-value {{ $checkOut ? '' : 'is-empty' }}" data-check-out>
                        {{ $checkOut?->format('H:i') ?? '—' }}
                    </div>
                </div>
                <div class="status-tile">
                    <div class="status-tile-label">Status</div>
                    <span class="badge-soft badge-soft-{{ $statusColor }}" data-status-badge
                          aria-live="polite">{{ $statusLabel }}</span>
                </div>
            </div>

            <div class="attendance-actions">
                <button type="submit" class="btn-attendance btn-check-in" data-action="check-in"
                        @disabled($employees->isEmpty() || ! $selected || ! $canAttend || $checkIn !== null)>
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    Absen Masuk
                </button>
                <button type="submit" formaction="{{ route('attendance.check-out') }}"
                        class="btn-attendance btn-check-out" data-action="check-out"
                        @disabled($employees->isEmpty() || ! $selected || ! $canAttend || $checkIn === null || $checkOut !== null)>
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    Absen Pulang
                </button>
            </div>

            <p class="attendance-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Tanggal dan jam dicatat otomatis oleh server. Absensi hanya dapat dilakukan satu kali per hari.
            </p>
        </form>

        <div class="attendance-footer">
            <span>Waktu server · Asia/Jakarta</span>
            <a href="{{ route('login') }}">
                <i class="bi bi-shield-lock" aria-hidden="true"></i> Panel admin
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/attendance.js') }}"></script>
@endpush
