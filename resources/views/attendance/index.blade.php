@extends('layouts.app')

@section('title', 'Kelola Absensi')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-clipboard-check"></i> Daftar Absensi
            </div>
            <a href="{{ route('attendance.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Absensi
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($attendance->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendance as $att)
                            <tr>
                                <td>{{ $att->date->format('d-m-Y') }}</td>
                                <td><strong>{{ $att->student->name ?? '-' }}</strong></td>
                                <td>{{ $att->class->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $att->status == 'Hadir' ? 'success' : ($att->status == 'Sakit' ? 'warning' : ($att->status == 'Izin' ? 'info' : 'danger')) }}">
                                        {{ $att->status }}
                                    </span>
                                </td>
                                <td>{{ $att->notes ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('attendance.edit', $att) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('attendance.destroy', $att) }}" style="display:inline;">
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
            <nav>
                {{ $attendance->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data absensi. <a href="{{ route('attendance.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
