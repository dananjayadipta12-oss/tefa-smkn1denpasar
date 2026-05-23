<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - TeFa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f4f7f6, #e9ecef); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-login { border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 420px; background: white; }
    </style>
</head>
<body>

<div class="card card-login p-4 p-md-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-success mb-1">Admin Portal</h3>
        <p class="text-muted small">Teaching Factory SMKN 1 Denpasar</p>
    </div>

    <!-- Validasi Error Alert -->
    @if ($errors->any())
        <div class="alert alert-danger p-2 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Alamat Email</label>
            <input type="email" name="email" class="form-control py-2.5" placeholder="admin@skensa.com" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
            <input type="password" name="password" class="form-control py-2.5" placeholder="••••••••" required autocomplete="current-password">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
            <label class="form-check-label small text-muted" for="remember_me">Ingat akun saya</label>
        </div>

        <button type="submit" class="btn btn-success w-100 py-2.5 fw-bold rounded shadow-sm">
            Masuk ke Dashboard
        </button>
    </form>
</div>

</body>
</html>