@extends('layouts.public')

@section('title', 'Masuk Administrator')
@section('body-class', 'login-body')

@section('content')
<div class="login-card">
    <div class="login-brand">
        <span class="brand-mark" aria-hidden="true">OS</span>
        <span>
            <span class="brand-name d-block">OS Attendance</span>
            <span class="brand-sub text-muted">Outsourcing Workforce</span>
        </span>
    </div>

    <h1 class="login-title">Masuk ke panel admin</h1>
    <p class="login-subtitle">Kelola data site, karyawan, dan riwayat absensi.</p>

    @include('partials.flash')

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email administrator</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@perusahaan.com" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Masukkan password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">
            <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>
            Masuk
        </button>
    </form>

    <div class="login-footer">
        <a href="{{ route('attendance.index') }}" class="btn-link">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke halaman absensi
        </a>
        <div class="mt-2">OS Attendance System · Waktu server Asia/Jakarta</div>
    </div>
</div>
@endsection
