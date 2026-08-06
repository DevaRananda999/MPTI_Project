<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Sembako Nurbaya')</title>

    @if(session('success'))
        <meta name="flash-success" content="{{ session('success') }}">
    @endif
    @if(session('error'))
        <meta name="flash-error" content="{{ session('error') }}">
    @endif

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body style="background: var(--gray-50);">
    @php $user = session('user'); @endphp

    {{-- SHOP NAVBAR --}}
    <nav class="shop-navbar py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('shop.index') }}" class="shop-navbar-brand text-decoration-none">
                    <i class="bi bi-shop"></i>
                    Toko Nurbaya
                </a>

                <div class="d-flex align-items-center gap-3">
                    {{-- Search --}}
                    <form action="{{ route('shop.index') }}" method="GET" class="d-none d-md-block">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}" style="width: 260px;">
                        </div>
                    </form>

                    @if($user)
                        @php $role = $user['role'] ?? 'pelanggan'; @endphp

                        @if($role === 'pelanggan')
                            {{-- Cart for Pelanggan ONLY --}}
                            <a href="{{ route('shop.cart') }}" class="btn btn-outline-primary position-relative" style="border-radius: 50px;">
                                <i class="bi bi-cart3"></i>
                                <span class="d-none d-md-inline ms-1">Keranjang</span>
                            </a>
                        @endif

                        {{-- User dropdown --}}
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" style="border-radius: 50px;" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span class="d-none d-md-inline ms-1">{{ $user['nama'] ?? 'Akun' }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                @if($role === 'owner')
                                    <li><a class="dropdown-item fw-semibold text-primary" href="{{ route('owner.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                                @elseif($role === 'gudang')
                                    <li><a class="dropdown-item fw-semibold text-primary" href="{{ route('gudang.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Gudang</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('shop.pesanan.index') }}"><i class="bi bi-receipt me-2"></i>Pesanan Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('shop.profil') }}"><i class="bi bi-person me-2"></i>Edit Profil</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-shop').submit();">
                                        <i class="bi bi-box-arrow-left me-2"></i>Logout
                                    </a>
                                    <form id="logout-shop" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary-gradient">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    @yield('hero')

    <main class="container py-4">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="shop-footer">
        <div class="container">
            <p class="mb-1"><i class="bi bi-shop me-1"></i> Toko Sembako Nurbaya</p>
            <p class="mb-0" style="font-size: 0.78rem;">Terima kasih telah berbelanja di Toko Sembako Nurbaya</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
