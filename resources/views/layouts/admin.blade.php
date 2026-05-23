<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TeFa Skensa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background-color: #f8f9fa; }
        .sidebar { background-color: #212529; min-height: 100vh; color: white; }
        .sidebar .nav-link { color: #adbcca; }
        .sidebar .nav-link.active { color: white; background-color: #1e7e34; border-radius: 6px; }
        .sidebar .nav-link:hover { color: white; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 col-lg-2 sidebar p-3 d-flex flex-column">
            <h4 class="text-center fw-bold text-success mb-4 py-2 border-bottom border-secondary">
                <i class="bi bi-shield-lock me-2"></i>TeFa Admin
            </h4>
            <ul class="nav flex-column gap-2 mb-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.departments.*') ? 'active' : '' }}" href="{{ route('admin.departments.index') }}">
                        <i class="bi bi-building me-2"></i> Data Jurusan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                        <i class="bi bi-box-seam me-2"></i> Data Produk / Jasa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
                        <i class="bi bi-gear me-2"></i> Pengaturan Web
                    </a>
                </li>
            </ul>
            <div class="border-top border-secondary pt-3">
                <a class="nav-link text-warning fw-semibold mb-3" href="{{ route('frontend.index') }}" target="_blank">
                    <i class="bi bi-globe me-2"></i> Lihat Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 btn-sm fw-bold">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="col-md-9 col-lg-10 p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('admin_content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>