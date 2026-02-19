@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalInstitutions }}</div>
            <div class="stat-label">
                <i class="bi bi-building"></i> Lembaga
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalUsers }}</div>
            <div class="stat-label">
                <i class="bi bi-people"></i> Pengguna
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-number">{{ $totalStudents }}</div>
            <div class="stat-label">
                <i class="bi bi-person-check"></i> Siswa
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-number">{{ date('Y') }}</div>
            <div class="stat-label">
                <i class="bi bi-calendar3"></i> Tahun Akademik
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-speedometer2"></i> Informasi Dashboard
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Nama Pengguna:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-success">{{ ucfirst($user->status) }}</span>
                </p>
            </div>
            <div class="col-md-6">
                @if($institution)
                    <p><strong>Lembaga:</strong> {{ $institution->name }}</p>
                    <p><strong>Tipe:</strong> {{ Institution::getTypes()[$institution->type] ?? $institution->type }}</p>
                    <p><strong>Kepala Lembaga:</strong> {{ $institution->principal_name ?? '-' }}</p>
                @else
                    <p><strong>Role:</strong> Super Admin / Admin Yayasan</p>
                    <p><strong>Akses:</strong> Semua Lembaga</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <i class="bi bi-list-check"></i> Menu Cepat
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <a href="{{ route('students.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-person-check"></i> Kelola Siswa
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('classrooms.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-door-closed"></i> Kelola Kelas
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-clipboard-check"></i> Absensi
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('grades.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-file-earmark-text"></i> Nilai Siswa
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('users.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-people"></i> Kelola Pengguna
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="{{ route('institutions.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-building"></i> Lembaga
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
