<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->school_name ?? 'TeFa SMKN 1 Denpasar' }}</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar-tefa { background-color: #1e387e; }
        .hero-section { background: linear-gradient(135deg, #2861a7, #1e467e); color: white; padding: 60px 0; }
        .btn-whatsapp { background-color: #4525d3; color: white; border: none; }
        .btn-whatsapp:hover { background-color: #2028ba; color: white; }
        .card-product { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.07); transition: transform 0.2s; }
        .card-product:hover { transform: translateY(-5px); }
        .floating-cs { position: fixed; bottom: 25px; right: 25px; z-index: 999; }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-tefa shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('frontend.index') }}">
                <i class="bi bi-rocket-takeoff-fill me-2"></i>{{ $setting->school_name ?? 'TeFa Skensa' }}
            </a>
            <button class="navbar-brand btn btn-sm btn-outline-light text-white px-3 align-self-right" onclick="location.href='{{ route('admin.dashboard') }}'">
                <i class="bi bi-person-lock me-1"></i> Admin Area
            </button>
        </div>
    </nav>

    <!-- Konten Dinamis -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-1 fw-semibold">&copy; {{ date('Y') }} Teaching Factory - {{ $setting->school_name ?? 'SMK Negeri 1 Denpasar' }}</p>
            <small class="text-secondary">Dibuat dengan dedikasi penuh untuk keahlian rekayasa teknologi dan bisnis.</small>
        </div>
    </footer>

    <!-- Floating CS Button -->
    @if(isset($setting) && $setting->customer_service_whatsapp)
    <div class="floating-cs">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->customer_service_whatsapp) }}?text=Halo%20Customer%20Service%20TeFa%20Skensa,%20saya%20ingin%20bertanya..." target="_blank" class="btn btn-whatsapp rounded-pill shadow-lg px-4 py-2.5 fw-bold">
            <i class="bi bi-whatsapp me-2"></i> {{ $setting->customer_service_name ?? 'Hubungi CS' }}
        </a>
    </div>
    @endif

    <!-- Bootstrap JS Package Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>