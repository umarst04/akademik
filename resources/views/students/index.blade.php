@extends('layouts.app')

@section('title', 'Kelola Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-person-check"></i> Daftar Siswa
            </div>
            <a href="{{ route('students.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Siswa
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Lembaga</th>
                            <th>Tingkat</th>
                            <th>Orang Tua</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $student->nisn ?? '-' }}</td>
                                <td><strong>{{ $student->name }}</strong></td>
                                <td>{{ $student->institution->name ?? '-' }}</td>
                                <td>{{ $student->grade->name ?? '-' }}</td>
                                <td>{{ $student->parent_name ?? '-' }}</td>
                                <td>
                                    @if($student->status == 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($student->status == 'inactive')
                                        <span class="badge bg-warning">Nonaktif</span>
                                    @else
                                        <span class="badge bg-secondary">Lulus</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline;">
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
                {{ $students->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data siswa. <a href="{{ route('students.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
