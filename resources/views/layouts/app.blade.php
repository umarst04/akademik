<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Manajemen Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ecf0f1;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding-top: 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--secondary-color);
        }

        .sidebar .nav-label {
            padding: 15px 20px 10px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.6);
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .navbar {
            background: white;
            border-bottom: 2px solid var(--primary-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: var(--primary-color) !important;
            font-weight: 600;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            border: none;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-success {
            background-color: var(--success-color);
        }

        .btn-danger {
            background-color: var(--danger-color);
        }

        .btn-warning {
            background-color: var(--warning-color);
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }

        .table tbody tr:hover {
            background-color: #f5f5f5;
        }

        .badge {
            padding: 6px 12px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-number {
            font-size: 28px;
            font-weight: 600;
            color: var(--secondary-color);
        }

        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 14px;
        }

        .alert {
            border: none;
            border-radius: 8px;
        }

        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @auth
        <div class="sidebar">
            <div class="text-center mb-4">
                <h5 class="mb-0">
                    <i class="bi bi-mortarboard"></i> AKADEMIK
                </h5>
                <small>Manajemen Akademik</small>
            </div>

            <nav class="nav flex-column">
                <div class="nav-label">Menu Utama</div>
                <a class="nav-link {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                @if(auth()->user()->hasPermission('manage-institutions') || auth()->user()->role_id == null)
                    <div class="nav-label">Administrasi</div>
                    <a class="nav-link {{ Route::currentRouteName() == 'institutions.index' ? 'active' : '' }}" href="{{ route('institutions.index') }}">
                        <i class="bi bi-building"></i> Lembaga
                    </a>
                    <a class="nav-link {{ Route::currentRouteName() == 'roles.index' ? 'active' : '' }}" href="{{ route('roles.index') }}">
                        <i class="bi bi-shield-check"></i> Role & Hak Akses
                    </a>
                @endif

                @if(auth()->user()->hasPermission('manage-users'))
                    <a class="nav-link {{ Route::currentRouteName() == 'users.index' ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-people"></i> Pengguna
                    </a>
                @endif

                @if(auth()->user()->hasPermission('manage-students'))
                    <div class="nav-label">Akademik</div>
                    <a class="nav-link {{ Route::currentRouteName() == 'students.index' ? 'active' : '' }}" href="{{ route('students.index') }}">
                        <i class="bi bi-person-check"></i> Siswa
                    </a>
                @endif

                @if(auth()->user()->hasPermission('manage-classes'))
                    <a class="nav-link {{ Route::currentRouteName() == 'classrooms.index' ? 'active' : '' }}" href="{{ route('classrooms.index') }}">
                        <i class="bi bi-door-closed"></i> Kelas
                    </a>
                @endif

                @if(auth()->user()->hasPermission('manage-lessons'))
                    <a class="nav-link {{ Route::currentRouteName() == 'lessons.index' ? 'active' : '' }}" href="{{ route('lessons.index') }}">
                        <i class="bi bi-book"></i> Pelajaran
                    </a>
                @endif

                @if(auth()->user()->hasPermission('manage-attendance'))
                    <a class="nav-link {{ Route::currentRouteName() == 'attendance.index' ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                        <i class="bi bi-clipboard-check"></i> Absensi
                    </a>
                @endif

                @if(auth()->user()->hasPermission('manage-grades'))
                    <a class="nav-link {{ Route::currentRouteName() == 'grades.index' ? 'active' : '' }}" href="{{ route('grades.index') }}">
                        <i class="bi bi-file-earmark-text"></i> Nilai
                    </a>
                @endif

                <div class="nav-label">Profil</div>
                <form method="POST" action="{{ route('logout') }}" class="nav-link p-0">
                    @csrf
                    <button type="submit" class="nav-link border-0" style="width: 100%; text-align: left;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </nav>
        </div>

        <div class="main-content">
            <nav class="navbar navbar-expand-lg navbar-light mb-4">
                <div class="container-fluid">
                    <span class="navbar-text">
                        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        @if(auth()->user()->institution_id)
                            <small class="text-muted ms-2">• {{ auth()->user()->institution->name ?? 'N/A' }}</small>
                        @endif
                    </span>
                </div>
            </nav>

            @if($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($message = Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    @else
        @yield('content')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>
</html>
