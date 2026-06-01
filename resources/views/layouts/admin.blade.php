<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TeFa Skensa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* --- SIDEBAR FULL HEIGHT & STRAIGHT CORNERS --- */
        .sidebar-container {
            padding: 0 !important;
            /* Hapus padding luar agar menempel ke tepi layar */
        }

        .sidebar {
            background: linear-gradient(135deg, #111827 0%, #0f172a 100%);
            color: #f8fafc;
            border-radius: 0 !important;
            /* Hapus border radius total */
            box-shadow: 4px 0 25px rgba(15, 23, 42, 0.15);

            height: 100vh;
            /* Pas dari atas sampai bawah layar */
            position: sticky;
            top: 0;

            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            padding: 2rem 1.25rem 1.5rem 1.25rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Branding Logo Area */
        .sidebar-brand {
            font-size: 1.35rem;
            letter-spacing: -0.5px;
        }

        .brand-glow {
            color: #2dd4bf;
            text-shadow: 0 0 12px rgba(45, 212, 191, 0.4);
        }

        /* Desain Navigasi Link Menu */
        .sidebar .nav-link {
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.925rem;
            padding: 0.85rem 1.1rem;
            border-radius: 14px;
            /* Tombol menu di dalam tetap melengkung estetis */
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
            background: transparent;
            border: 1px solid transparent;
            transition:
                color 0.3s ease,
                background-color 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                border-color 0.35s ease,
                transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
                box-shadow 0.35s ease;
        }

        /* Efek Hover Menu */
        .sidebar .nav-link:hover {
            color: #f8fafc;
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
            transform: translateX(4px);
        }

        /* Efek Menu Saat Aktif */
        .sidebar .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%) !important;
            border-color: rgba(45, 212, 191, 0.2);
            box-shadow:
                0 4px 15px rgba(13, 148, 136, 0.35),
                inset 0 2px 4px rgba(255, 255, 255, 0.15);
            transform: scale(1.02) translateX(4px);
        }

        .sidebar .nav-link i {
            font-size: 1.15rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .sidebar .nav-link.active i {
            transform: scale(1.1) rotate(-3deg);
            color: #2dd4bf;
        }

        /* --- BAGIAN BAWAH SIDEBAR (TOMBOL LIHAT WEBSITE) --- */
        .sidebar-footer {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            padding: 0.5rem;
        }

        .btn-view-web {
            color: #fbbf24 !important;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 0.75rem 1rem !important;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-view-web:hover {
            background-color: rgba(251, 191, 36, 0.1) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.1);
        }

        /* Area Konten Dinamis */
        .main-content-area {
            padding: 2.5rem 2.5rem 2.5rem 2rem;
            /* Diatur seimbang dengan hilangnya padding sidebar */
            display: flex;
            flex-direction: column;
        }

        /* Alert Custom */
        .alert-premium {
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-left: 5px solid #10b981;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            color: #1e293b;
        }
    </style>
</head>

<body>

    <div class="container-fluid p-0">
        <div class="row g-0">

            <div class="col-md-3 col-lg-2 sidebar-container d-none d-md-block">
                <div class="sidebar">
                    <div class="flex-grow-1">
                        <div
                            class="sidebar-brand text-center fw-bold mb-4 pb-3 border-bottom border-secondary border-opacity-25 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-shield-lock-fill brand-glow"></i>
                            <span style="color: #ffffff;">TeFa <span class="fw-semibold"
                                    style="color: #ffffff; opacity: 0.95;">Admin</span></span>
                        </div>

                        <ul class="nav flex-column gap-2">
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.departments.*') ? 'active' : '' }}"
                                    href="{{ route('admin.departments.index') }}">
                                    <i class="bi bi-building"></i> Data Jurusan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.products.*') ? 'active' : '' }}"
                                    href="{{ route('admin.products.index') }}">
                                    <i class="bi bi-box-seam"></i> Data Produk / Jasa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.settings.*') ? 'active' : '' }}"
                                    href="{{ route('admin.settings.edit') }}">
                                    <i class="bi bi-gear"></i> Pengaturan Web
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="sidebar-footer mt-auto">
                        <a class="btn-view-web fw-bold" href="{{ route('frontend.index') }}" target="_blank">
                            <i class="bi bi-globe fs-5"></i> Lihat Website
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-9 col-lg-10 main-content-area">
                <div class="d-flex flex-column flex-grow-1">
                    @if(session('success'))
                        <div class="alert alert-premium alert-dismissible fade show border-0 p-3 mb-4" role="alert">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                    <span class="fw-semibold">{{ session('success') }}</span>
                                </div>
                                <button type="button" class="btn-close shadow-none position-static p-1"
                                    data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    @endif

                    @yield('admin_content')
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>