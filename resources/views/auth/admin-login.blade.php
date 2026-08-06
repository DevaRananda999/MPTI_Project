<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin - Toko Sembako Nurbaya</title>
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
                <div class="auth-logo-icon bg-dark text-white shadow-sm border-0">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h1 class="auth-title">Portal Admin</h1>
                <p class="auth-subtitle">Masuk ke Portal Pengelola</p>
            </div>

            <form method="POST" action="{{ route('admin.login.process') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    </div>
                    @error('email')<div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                            <i class="bi bi-eye" id="password-toggle"></i>
                        </button>
                    </div>
                    @error('password')<div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember" style="font-size:0.85rem;">Ingat saya</label>
                    </div>
                    <a href="{{ route('forgot-password') }}" style="font-size:0.85rem; color: var(--primary);">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary-gradient w-100 py-2 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>

                <p class="text-center mb-0" style="font-size:0.85rem; color: var(--gray-500);">
                    Kembali ke <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600;">Halaman Utama</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = document.getElementById(id + '-toggle');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
