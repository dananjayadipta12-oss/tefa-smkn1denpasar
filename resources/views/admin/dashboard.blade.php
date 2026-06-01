@extends('layouts.admin')

@section('admin_content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <style>
        .admin-tefa-wrapper {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            color: #1e293b;
            /* GRADASI BIRU MUDA KE BIRU LANGIT */
            background: linear-gradient(135deg, #e0f2fe 0%, #93c5fd 100%);
            margin-top: 1.5rem;
            padding: 3.5rem 2.5rem;
            border-radius: 24px;
            box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.02);
            min-height: 85vh;
        }

        .admin-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .admin-subheading {
            color: #000000 !important;
            font-weight: 500;
            opacity: 0.85;
        }

        /* Stat Card Upgrades */
        .stat-card {
            border: none !important;
            border-radius: 16px !important;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background-color: #ffffff;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(15, 23, 42, 0.08) !important;
        }

        .stat-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #64748b;
        }

        .stat-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2rem;
            color: #0f172a;
        }

        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.35rem;
        }

        /* Tombol Logout Kustom */
        .btn-logout {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 12px;
            padding: 0.6rem 1.2rem;
            transition: all 0.2s ease;
            background-color: #ffffff;
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-logout:hover {
            background-color: #ef4444;
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(239, 68, 68, 0.15);
            transform: translateY(-2px);
        }
    </style>

    <div class="admin-tefa-wrapper container-fluid">
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold admin-heading mb-1">
                    <i class="bi bi-grid-1x2-fill me-2 text-primary"></i>Dashboard Ringkasan
                </h2>
                <p class="admin-subheading small mb-0">Selamat datang di panel kendali Teaching Factory SMK Negeri 1
                    Denpasar.</p>
            </div>
            <div class="col-auto">
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                    @csrf
                    <button type="submit" class="btn btn-logout shadow-sm d-flex align-items-center">
                        <i class="bi bi-box-arrow-right me-2 fs-5"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3 h-100">
                    <div class="card-body p-2 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="stat-title text-uppercase fw-bold mb-1 d-block">Total Jurusan</span>
                            <h2 class="fw-bold mb-0 stat-value">{{ $totalDepartments }}</h2>
                        </div>
                        <div class="icon-shape bg-success bg-opacity-10 text-success">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3 h-100">
                    <div class="card-body p-2 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="stat-title text-uppercase fw-bold mb-1 d-block">Katalog Produk</span>
                            <h2 class="fw-bold mb-0 stat-value">{{ $totalProducts }}</h2>
                        </div>
                        <div class="icon-shape bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3 h-100">
                    <div class="card-body p-2 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="stat-title text-uppercase fw-bold mb-1 d-block">Tipe Barang</span>
                            <h2 class="fw-bold mb-0 stat-value">{{ $totalBarang }}</h2>
                        </div>
                        <div class="icon-shape bg-info bg-opacity-10 text-info">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3 h-100">
                    <div class="card-body p-2 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="stat-title text-uppercase fw-bold mb-1 d-block">Tipe Jasa</span>
                            <h2 class="fw-bold mb-0 stat-value">{{ $totalJasa }}</h2>
                        </div>
                        <div class="icon-shape bg-warning bg-opacity-10 text-warning-emphasis">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4 p-4 bg-white" style="border-radius: 16px;">
            <div class="card-body p-1">
                <h5 class="fw-bold text-dark mb-2"
                    style="font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.2px;">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i>Panduan Cepat Admin
                </h5>
                <p class="mb-0 small leading-relaxed" style="color: #000000; font-weight: 500; opacity: 0.85;">
                    Gunakan menu di samping kiri untuk mengelola kategori jurusan sekolah yang berpartisipasi, memperbarui
                    entri produk/jasa komersial siswa, serta melakukan penyesuaian teks sambutan hero dan nomor kontak resmi
                    Customer Service utama web TeFa.
                </p>
            </div>
        </div>
    </div>
@endsection