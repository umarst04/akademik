@extends('layouts.app')

@section('title', 'Kelola Lembaga')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-building"></i> Daftar Lembaga
            </div>
            <a href="{{ route('institutions.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Lembaga
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($institutions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Lembaga</th>
                            <th>Tipe</th>
                            <th>Kepala Lembaga</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($institutions as $institution)
                            <tr>
                                <td>
                                    <strong>{{ $institution->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ Institution::getTypes()[$institution->type] ?? $institution->type }}
                                    </span>
                                </td>
                                <td>{{ $institution->principal_name ?? '-' }}</td>
                                <td>{{ $institution->email ?? '-' }}</td>
                                <td>
                                    @if($institution->status == 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('institutions.show', $institution) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('institutions.destroy', $institution) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data lembaga. <a href="{{ route('institutions.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
