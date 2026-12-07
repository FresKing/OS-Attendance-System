@extends('layouts.admin')

@section('title', 'Data Site')
@section('page-eyebrow', 'Master data')
@section('page-title', 'Data Site')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Data site</h2>
        <p class="page-subtitle">Kelola lokasi penempatan karyawan outsourcing beserta status operasionalnya.</p>
    </div>
    <a href="{{ route('admin.sites.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
        Tambah site
    </a>
</div>

<div class="card-panel">
    <div class="panel-head">
        <div>
            <h3 class="panel-title">Daftar site</h3>
            <p class="panel-subtitle">Total {{ $sites->total() }} site terdaftar</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-os">
            <thead>
                <tr>
                    <th scope="col">Site</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Karyawan</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sites as $site)
                    <tr>
                        <td>
                            <div class="cell-person">
                                <span class="summary-site-icon"><i class="bi bi-building" aria-hidden="true"></i></span>
                                <div class="cell-person-name">{{ $site->name }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted-sm">{{ $site->address ?: 'Belum diisi' }}</span>
                        </td>
                        <td>
                            <span class="badge-plain bg-light text-dark">{{ $site->employees_count }} orang</span>
                        </td>
                        <td>
                            <span class="badge-soft badge-soft-{{ $site->is_active ? 'success' : 'secondary' }}">
                                {{ $site->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.sites.edit', $site) }}" class="btn btn-soft btn-icon"
                                   title="Edit {{ $site->name }}" aria-label="Edit {{ $site->name }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.sites.destroy', $site) }}"
                                      data-confirm="Hapus site {{ $site->name }}? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-icon"
                                            title="Hapus {{ $site->name }}" aria-label="Hapus {{ $site->name }}">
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
                                <span class="empty-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                <h3>Belum ada site</h3>
                                <p>Tambahkan site pertama untuk mulai menempatkan karyawan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($sites->hasPages())
        <div class="page-footer">
            <span class="page-footer-note">
                Menampilkan {{ $sites->firstItem() }}–{{ $sites->lastItem() }} dari {{ $sites->total() }} site
            </span>
            {{ $sites->links() }}
        </div>
    @endif
</div>
@endsection
