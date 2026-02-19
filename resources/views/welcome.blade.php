<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Akademik | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .hero-section {
            color: white;
            text-align: center;
            animation: fadeInDown 0.8s ease-in;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        .btn-hero {
            padding: 12px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-hero {
            background-color: #f39c12;
            border: none;
            color: white;
        }

        .btn-primary-hero:hover {
            background-color: #e67e22;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-secondary-hero {
            background-color: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-secondary-hero:hover {
            background-color: white;
            color: #2c3e50;
            transform: translateY(-3px);
        }

        .features {
            background: white;
            padding: 60px 0;
            margin-top: 60px;
        }

        .feature-card {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            background: #f8f9fa;
            height: 100%;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: white;
        }

        .feature-icon {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 20px;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-custom {
            background: rgba(255,255,255,0.95);
            padding: 1rem 0;
        }

        .navbar-custom .navbar-brand {
            color: #2c3e50 !important;
            font-weight: 700;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="">
                <i class="bi bi-mortarboard"></i> AKADEMIK
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary me-2">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-person-plus"></i> Daftar
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid pt-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="hero-section">
                    <h1>
                        <i class="bi bi-mortarboard-fill"></i> Sistem Manajemen Akademik
                    </h1>
                    <p>Solusi terintegrasi untuk mengelola institusi pendidikan multi-lembaga (TK, SD, SMP, SMA, SMK)</p>
                    <div class="gap-3">
                        <a href="{{ route('login') }}" class="btn btn-hero btn-primary-hero me-3">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                        </a>
                        <a href="#features" class="btn btn-hero btn-secondary-hero">
                            <i class="bi bi-info-circle"></i> Pelajari Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <section id="features" class="features">
            <div class="container">
                <h2 class="text-center mb-5" style="color: #2c3e50;">
                    <strong>Fitur Unggulan</strong>
                </h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <h5>Multi Lembaga</h5>
                            <p>Kelola TK, SD, SMP, SMA, dan SMK dalam satu sistem dengan data terisolasi per lembaga</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h5>Role Based Access</h5>
                            <p>Kontrol akses berdasarkan role dengan manajemen hak akses yang fleksibel dan aman</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-person-check"></i>
                            </div>
                            <h5>Manajemen Siswa</h5>
                            <p>Kelola data siswa, NISN, kelas, dan informasi orang tua dengan lengkap</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <h5>Absensi Digital</h5>
                            <p>Catat kehadiran siswa dengan status (Hadir, Sakit, Izin, Alpha) secara digital</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <h5>Penilaian Nilai</h5>
                            <p>Input nilai harian, UTS, dan UAS dengan perhitungan otomatis dan laporan transaksi</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-door-closed"></i>
                            </div>
                            <h5>Manajemen Kelas</h5>
                            <p>Atur kelas, guru wali, dan mata pelajaran dengan mudah dan terstruktur</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div style="text-align: center; padding: 40px 0; color: white;">
            <p><small>&copy; 2024 Sistem Manajemen Akademik v1.0 | Untuk Lembaga Pendidikan Indonesia</small></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
