<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Toko Sembako Nurbaya</title>
    @if(session('error'))<meta name="flash-error" content="{{ session('error') }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card animate-fade-in" style="max-width: 480px;">
            <div class="auth-logo">
                <div class="auth-logo-icon"><i class="bi bi-person-plus"></i></div>
                <h1 class="auth-title">Buat Akun</h1>
                <p class="auth-subtitle">Daftar untuk mulai belanja di Toko Nurbaya</p>
            </div>

            <form method="POST" action="{{ route('register.process') }}">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                    @error('nama')<div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email')<div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Min. 6 karakter" required>
                        @error('password')<div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label">No. Telepon <span class="text-muted">(opsional)</span></label>
                    <input type="text" class="form-control" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx">
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label">Alamat <span class="text-muted">(opsional)</span></label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary-gradient w-100 py-2 mb-3">
                    <i class="bi bi-person-plus me-1"></i> Daftar
                </button>

                <p class="text-center mb-0" style="font-size:0.85rem; color: var(--gray-500);">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600;">Masuk di sini</a>
                </p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
