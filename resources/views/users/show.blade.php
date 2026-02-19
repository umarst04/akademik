@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person"></i> Detail Pengguna
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Nama:</strong> {{ $user->name }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>NIP:</strong> {{ $user->nip ?? '-' }}</p>
                        <p><strong>Telepon:</strong> {{ $user->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Lembaga:</strong> {{ $user->institution->name ?? '-' }}</p>
                        <p><strong>Role:</strong> {{ $user->role->name ?? 'Belum Ditentukan' }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                @if($user->permissions->count() > 0)
                    <h6>Permissions</h6>
                    <div class="mb-3">
                        @foreach($user->permissions as $permission)
                            <span class="badge bg-info">{{ $permission->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
