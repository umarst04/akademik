@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person"></i> Detail Siswa
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nama Lengkap:</strong> {{ $student->name }}</p>
                        <p><strong>NISN:</strong> {{ $student->nisn ?? '-' }}</p>
                        <p><strong>Jenis Kelamin:</strong> {{ $student->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</p>
                        <p><strong>Tanggal Lahir:</strong> {{ $student->date_of_birth?->format('d-m-Y') ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Lembaga:</strong> {{ $student->institution->name ?? '-' }}</p>
                        <p><strong>Tingkat:</strong> {{ $student->grade->name ?? '-' }}</p>
                        <p><strong>Kelas:</strong> {{ $student->class->name ?? '-' }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $student->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Alamat</h6>
                        <p>{{ $student->address ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Data Orang Tua</h6>
                        <p><strong>Nama:</strong> {{ $student->parent_name ?? '-' }}</p>
                        <p><strong>Telepon:</strong> {{ $student->parent_phone ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-earmark-text"></i> Nilai Siswa
            </div>
            <div class="card-body">
                @if($student->grades->count() > 0)
                    <div class="list-group">
                        @foreach($student->grades->take(5) as $grade)
                            <a href="{{ route('grades.index') }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $grade->lesson->name ?? 'Unknown' }}</h6>
                                    <small>{{ number_format($grade->final_score, 2) }}</small>
                                </div>
                                <small class="text-muted">Semester {{ $grade->semester }} - {{ $grade->year }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Belum ada nilai</p>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-clipboard-check"></i> Absensi Terbaru
            </div>
            <div class="card-body">
                @if($student->attendances->count() > 0)
                    <div class="list-group">
                        @foreach($student->attendances->take(5) as $att)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <small>{{ $att->date->format('d-m-Y') }}</small>
                                    <span class="badge bg-{{ $att->status == 'Hadir' ? 'success' : 'warning' }}">
                                        {{ $att->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Belum ada data absensi</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
