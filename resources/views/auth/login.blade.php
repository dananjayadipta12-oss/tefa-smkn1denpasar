<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - TeFa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

    <style>
        body { 
            font-family: 'Inter', sans-serif;
            /* Background gradasi meluruh premium yang seimbang */
            background: radial-gradient(circle at 10% 20%, rgba(47, 85, 212, 0.08) 0%, rgba(255, 255, 255, 0) 80%),
                        linear-gradient(135deg, #f4f6f9 0%, #e9ecef 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            -webkit-font-smoothing: antialiased;
        }

        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Card Custom Elegan */
        .card-login { 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06); 
            width: 100%; 
            max-width: 430px; 
            background: white; 
        }

        /* Representasi Visual Logo Atas */
        .logo-badge {
            width: 56px;
            height: 56px;
            background-color: rgba(47, 85, 212, 0.1);
            color: #2f55d4;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 16px;
        }

        /* Kolom Input Custom dengan Ikon di Dalamnya */
        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: color 0.2s ease;
            z-index: 5;
            font-size: 1.1rem;
        }

        .input-group-custom .form-control {
            border-radius: 12px;
            padding: 12px 16px 12px 48px;
            border: 2px solid #e2e8f0;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.25s ease;
            background-color: #f8fafc;
        }

        /* Efek Fokus Input Aktif */
        .input-group-custom .form-control:focus {
            background-color: #ffffff;
            border-color: #2f55d4;
            box-shadow: 0 0 0 4px rgba(47, 85, 212, 0.12);
        }

        /* Mengubah warna ikon saat input sedang aktif */
        .input-group-custom .form-control:focus + i {
            color: #2f55d4;
        }

        /* Tombol Masuk Custom */
        .btn-premium {
            background-color: #2f55d4;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: -0.1px;
            transition: all 0.25s ease;
        }

        .btn-premium:hover {
            background-color: #1e3c96;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(47, 85, 212, 0.25);
        }

        .btn-premium:active {
            transform: translateY(0);
        }

        .form-check-input:checked {
            background-color: #2f55d4;
            border-color: #2f55d4;
        }
    </style>
</head>
<body>

<div class="card card-login p-4 p-md-5 mx-3">
    <div class="text-center mb-4">
        <div class="logo-badge shadow-sm">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <h3 class="fw-bold font-heading mb-1" style="color: #1e293b; font-weight: 800; letter-spacing: -0.5px;">Admin Portal</h3>
        <p class="text-muted small mb-0">Teaching Factory SMKN 1 Denpasar</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger p-3 border-0 rounded-3 small mb-4 d-flex align-items-start gap-2" style="background-color: #fff1f2; color: #991b1b;">
            <i class="bi bi-exclamation-circle-fill mt-0.5"></i>
            <ul class="mb-0 ps-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary font-heading mb-1.5">Alamat Email</label>
            <div class="input-group-custom">
                <input type="email" name="email" class="form-control" placeholder="admin@skensa.com" value="{{ old('email') }}" required autofocus autocomplete="username">
                <i class="bi bi-envelope"></i>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary font-heading mb-1.5">Kata Sandi</label>
            <div class="input-group-custom">
                <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                <i class="bi bi-lock"></i>
            </div>
        </div>

        <div class="mb-4 form-check d-flex align-items-center gap-1">
            <input type="checkbox" id="remember_me" name="remember" class="form-check-input mt-0" style="cursor: pointer;">
            <label class="form-check-label small text-muted select-none" for="remember_me" style="cursor: pointer; font-size: 0.85rem;">Ingat akun saya</label>
        </div>

        <button type="submit" class="btn btn-premium w-100 font-heading shadow-sm">
            Masuk ke Dashboard <i class="bi bi-arrow-right-short fs-5 align-middle ms-1"></i>
        </button>
    </form>
</div>

</body>
</html>