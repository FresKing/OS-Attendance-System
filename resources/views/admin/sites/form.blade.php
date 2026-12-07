@extends('layouts.admin')

@section('title', $site->exists ? 'Edit Site' : 'Tambah Site')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Site')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">{{ $site->exists ? 'Edit site' : 'Tambah site' }}</h2>
        <p class="page-subtitle">
            {{ $site->exists ? 'Perbarui informasi lokasi penempatan karyawan.' : 'Lengkapi informasi lokasi penempatan karyawan baru.' }}
        </p>
    </div>
    <a href="{{ route('admin.sites.index') }}" class="btn btn-soft">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<form method="POST"
      action="{{ $site->exists ? route('admin.sites.update', $site) : route('admin.sites.store') }}">
    @csrf
    @if ($site->exists)
        @method('PUT')
    @endif

    <div class="card-panel" style="max-width: 760px;">
        <div class="panel-head">
            <div>
                <h3 class="panel-title">Informasi site</h3>
                <p class="panel-subtitle">Nama site wajib unik dan mudah dikenali karyawan.</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="mb-3">
                <label for="name" class="form-label">Nama site <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $site->name) }}" maxlength="150" required
                       placeholder="Contoh: Site Surabaya">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Alamat site</label>
                <textarea name="address" id="address" rows="3"
                          class="form-control @error('address') is-invalid @enderror"
                          maxlength="1000"
                          placeholder="Alamat lengkap lokasi penempatan">{{ old('address', $site->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Opsional, ditampilkan pada halaman absensi karyawan.</div>
            </div>

            <div class="mb-3">
                <input type="hidden" name="is_active" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                           id="is_active" value="1" @checked(old('is_active', $site->exists ? $site->is_active : true))>
                    <label class="form-check-label" for="is_active">
                        Site aktif dan dapat digunakan untuk absensi
                    </label>
                </div>
                @error('is_active')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    {{ $site->exists ? 'Simpan perubahan' : 'Simpan site' }}
                </button>
                <a href="{{ route('admin.sites.index') }}" class="btn btn-soft">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection
