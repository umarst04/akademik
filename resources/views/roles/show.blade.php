@extends('layouts.app')

@section('title', 'Detail Role')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-shield-check"></i> Detail Role
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p><strong>Nama Role:</strong> {{ $role->name }}</p>
                    <p><strong>Lembaga:</strong> {{ $role->institution->name ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $role->is_active ? 'success' : 'danger' }}">
                            {{ $role->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </p>
                    <p><strong>Deskripsi:</strong> {{ $role->description ?? '-' }}</p>
                </div>

                <hr>

                <h6>Hak Akses (Permissions)</h6>
                @if($role->permissions->count() > 0)
                    <div class="mb-3">
                        @foreach($role->permissions->groupBy('category') as $category => $perms)
                            <div class="mb-3">
                                <small class="text-muted"><strong>{{ $category ?? 'Umum' }}</strong></small>
                                <div>
                                    @foreach($perms as $permission)
                                        <span class="badge bg-info">{{ $permission->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Tidak ada permissions</p>
                @endif
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
