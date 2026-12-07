@extends('layouts.admin')

@section('title', 'Data Karyawan')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Karyawan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Data karyawan</h2>
        <p class="page-subtitle">Kelola identitas karyawan outsourcing dan site penempatannya.</p>
    </div>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
        Tambah karyawan
    </a>
</div>

<div class="card-panel">
    <div class="panel-head">
        <div>
            <h3 class="panel-title">Daftar karyawan</h3>
            <p class="panel-subtitle">Total {{ $employees->total() }} karyawan terdaftar</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-os">
            <thead>
                <tr>
                    <th scope="col">ID Karyawan</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Site penempatan</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td><span class="cell-mono">{{ $employee->employee_id }}</span></td>
                        <td>
                            <div class="cell-person">
                                <span class="avatar">{{ $employee->initials }}</span>
                                <div>
                                    <div class="cell-person-name">{{ $employee->name }}</div>
                                    <div class="cell-person-meta">Terdaftar {{ $employee->created_at?->translatedFormat('d M Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="cell-person-name">{{ $employee->site?->name ?? '—' }}</div>
                            <div class="cell-person-meta">{{ $employee->site?->is_active ? 'Site aktif' : 'Site nonaktif' }}</div>
                        </td>
                        <td>
                            <span class="badge-soft badge-soft-{{ $employee->is_active ? 'success' : 'secondary' }}">
                                {{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-soft btn-icon"
                                   title="Edit {{ $employee->name }}" aria-label="Edit {{ $employee->name }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}"
                                      data-confirm="Hapus karyawan {{ $employee->name }}? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-icon"
                                            title="Hapus {{ $employee->name }}" aria-label="Hapus {{ $employee->name }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <span class="empty-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                                <h3>Belum ada karyawan</h3>
                                <p>Tambahkan karyawan pertama dan tentukan site penempatannya.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($employees->hasPages())
        <div class="page-footer">
            <span class="page-footer-note">
                Menampilkan {{ $employees->firstItem() }}–{{ $employees->lastItem() }} dari {{ $employees->total() }} karyawan
            </span>
            {{ $employees->links() }}
        </div>
    @endif
</div>
@endsection
