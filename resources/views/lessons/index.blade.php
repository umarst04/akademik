@extends('layouts.app')

@section('title', 'Kelola Pelajaran')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-book"></i> Daftar Pelajaran
            </div>
            <a href="{{ route('lessons.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Pelajaran
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($lessons->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Pelajaran</th>
                            <th>Kode</th>
                            <th>Lembaga</th>
                            <th>Guru Pengajar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lessons as $lesson)
                            <tr>
                                <td><strong>{{ $lesson->name }}</strong></td>
                                <td>
                                    @if($lesson->code)
                                        <span class="badge bg-secondary">{{ $lesson->code }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $lesson->institution->name ?? '-' }}</td>
                                <td>{{ $lesson->teacher->name ?? '-' }}</td>
                                <td>{{ Str::limit($lesson->description, 50) ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('lessons.show', $lesson) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('lessons.destroy', $lesson) }}" style="display:inline;">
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
                {{ $lessons->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data pelajaran. <a href="{{ route('lessons.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
