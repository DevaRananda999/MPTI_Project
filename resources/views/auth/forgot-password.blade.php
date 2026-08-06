<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Toko Sembako Nurbaya</title>
    @if(session('success'))<meta name="flash-success" content="{{ session('success') }}">@endif
    @if(session('error'))<meta name="flash-error" content="{{ session('error') }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card animate-fade-in">
            <div class="auth-logo">
                <div class="auth-logo-icon"><i class="bi bi-key"></i></div>
                <h1 class="auth-title">Lupa Password</h1>
                <p class="auth-subtitle">Masukkan email untuk reset password</p>
            </div>

            <form method="POST" action="{{ route('forgot-password.process') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>

                <button type="submit" class="btn btn-primary-gradient w-100 py-2 mb-3">
                    <i class="bi bi-send me-1"></i> Kirim Link Reset
                </button>

                <p class="text-center mb-0" style="font-size:0.85rem;">
                    <a href="{{ route('login') }}" style="color: var(--primary);"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
