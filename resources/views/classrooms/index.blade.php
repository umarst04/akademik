@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-door-closed"></i> Daftar Kelas
            </div>
            <a href="{{ route('classrooms.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Kelas
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($classrooms->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Kelas</th>
                            <th>Lembaga</th>
                            <th>Tingkat</th>
                            <th>Guru Wali</th>
                            <th>Kapasitas</th>
                            <th>Jumlah Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classrooms as $classroom)
                            <tr>
                                <td><strong>{{ $classroom->name }}</strong></td>
                                <td>{{ $classroom->institution->name ?? '-' }}</td>
                                <td>{{ $classroom->grade->name ?? '-' }}</td>
                                <td>{{ $classroom->homeroomTeacher->name ?? '-' }}</td>
                                <td>{{ $classroom->capacity ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $classroom->students->count() }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('classrooms.show', $classroom) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('classrooms.edit', $classroom) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}" style="display:inline;">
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
                {{ $classrooms->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data kelas. <a href="{{ route('classrooms.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
