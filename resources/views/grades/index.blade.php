@extends('layouts.app')

@section('title', 'Kelola Nilai Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-file-earmark-text"></i> Daftar Nilai
            </div>
            <a href="{{ route('grades.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah Nilai
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($grades->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Pelajaran</th>
                            <th>Harian</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Semester</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grades as $grade)
                            <tr>
                                <td><strong>{{ $grade->student->name ?? '-' }}</strong></td>
                                <td>{{ $grade->lesson->name ?? '-' }}</td>
                                <td>{{ number_format($grade->daily_grade ?? 0, 1) }}</td>
                                <td>{{ number_format($grade->midterm_grade ?? 0, 1) }}</td>
                                <td>{{ number_format($grade->final_grade ?? 0, 1) }}</td>
                                <td>
                                    <strong>{{ number_format($grade->final_score ?? 0, 2) }}</strong>
                                </td>
                                <td>{{ $grade->semester }} - {{ $grade->year }}</td>
                                <td>
                                    <a href="{{ route('grades.edit', $grade) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('grades.destroy', $grade) }}" style="display:inline;">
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
                {{ $grades->links('pagination::bootstrap-5') }}
            </nav>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Belum ada data nilai. <a href="{{ route('grades.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
