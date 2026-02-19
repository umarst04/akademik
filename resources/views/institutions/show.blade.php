@extends('layouts.app')

@section('title', 'Detail Lembaga')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-building"></i> Detail Lembaga
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nama Lembaga:</strong> {{ $institution->name }}</p>
                        <p><strong>Tipe:</strong> {{ Institution::getTypes()[$institution->type] ?? $institution->type }}</p>
                        <p><strong>Kepala Lembaga:</strong> {{ $institution->principal_name ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $institution->email ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Telepon:</strong> {{ $institution->phone ?? '-' }}</p>
                        <p><strong>Tanggal Berdiri:</strong> {{ $institution->founded_at?->format('d-m-Y') ?? '-' }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $institution->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($institution->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6>Alamat</h6>
                    <p>{{ $institution->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('institutions.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart"></i> Statistik
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-muted small">Tingkat</p>
                    <p class="h5">{{ $institution->grades->count() }}</p>
                </div>
                <div class="mb-3">
                    <p class="text-muted small">Kelas</p>
                    <p class="h5">{{ $institution->grades->sum(fn($g) => $g->classes->count()) }}</p>
                </div>
                <div class="mb-3">
                    <p class="text-muted small">Total Pengguna</p>
                    <p class="h5">{{ $institution->users->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
