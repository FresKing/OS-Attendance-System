@extends('layouts.admin')

@section('title', $employee->exists ? 'Edit Karyawan' : 'Tambah Karyawan')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">{{ $employee->exists ? 'Edit karyawan' : 'Tambah karyawan' }}</h2>
        <p class="page-subtitle">
            {{ $employee->exists ? 'Perbarui identitas atau site penempatan karyawan.' : 'Lengkapi identitas karyawan dan tentukan site penempatannya.' }}
        </p>
    </div>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
        Kembali
    </a>
</div>

@if ($sites->isEmpty())
    <div class="alert-os alert-os-warning" role="alert">
        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
        <div>
            Belum ada site yang tersedia. <a href="{{ route('admin.sites.create') }}" class="fw-semibold">Tambahkan site</a>
            terlebih dahulu sebelum membuat data karyawan.
        </div>
    </div>
@endif

<form method="POST"
      action="{{ $employee->exists ? route('admin.employees.update', $employee) : route('admin.employees.store') }}">
    @csrf
    @if ($employee->exists)
        @method('PUT')
    @endif

    <div class="card-panel" style="max-width: 760px;">
        <div class="panel-head">
            <div>
                <h3 class="panel-title">Informasi karyawan</h3>
                <p class="panel-subtitle">ID karyawan digunakan untuk identifikasi pada riwayat absensi.</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label for="employee_id" class="form-label">ID karyawan <span class="text-danger">*</span></label>
                    <input type="text" name="employee_id" id="employee_id"
                           class="form-control @error('employee_id') is-invalid @enderror"
                           value="{{ old('employee_id', $employee->employee_id) }}" maxlength="30" required
                           placeholder="Contoh: OS001">
                    @error('employee_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Unik untuk setiap karyawan.</div>
                </div>

                <div class="col-md-7">
                    <label for="name" class="form-label">Nama lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $employee->name) }}" maxlength="150" required
                           placeholder="Contoh: Andi Saputra">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-3">
                <label for="site_id" class="form-label">Site penempatan <span class="text-danger">*</span></label>
                <select name="site_id" id="site_id" class="form-select @error('site_id') is-invalid @enderror" required>
                    <option value="">Pilih site penempatan…</option>
                    @foreach ($sites as $site)
                        <option value="{{ $site->id }}" @selected((string) old('site_id', $employee->site_id) === (string) $site->id)>
                            {{ $site->name }}{{ $site->is_active ? '' : ' (nonaktif)' }}
                        </option>
                    @endforeach
                </select>
                @error('site_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-3">
                <input type="hidden" name="is_active" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                           id="is_active" value="1" @checked(old('is_active', $employee->exists ? $employee->is_active : true))>
                    <label class="form-check-label" for="is_active">
                        Karyawan aktif dan dapat melakukan absensi
                    </label>
                </div>
                @error('is_active')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" @disabled($sites->isEmpty())>
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    {{ $employee->exists ? 'Simpan perubahan' : 'Simpan karyawan' }}
                </button>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection
