<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Toko Sembako Nurbaya</title>

    {{-- Flash Messages Meta --}}
    @if(session('success'))
        <meta name="flash-success" content="{{ session('success') }}">
    @endif
    @if(session('error'))
        <meta name="flash-error" content="{{ session('error') }}">
    @endif

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Custom CSS --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    @php
        $user = session('user');
        $role = $user['role'] ?? '';
    @endphp

    {{-- SIDEBAR OVERLAY (Mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-shop"></i>
            </div>
            <div class="sidebar-brand-text">
                Toko Nurbaya
                <small>Sistem Informasi Penjualan</small>
            </div>
        </div>

        <ul class="sidebar-menu">
            @if($role === 'owner')
                <li class="sidebar-menu-label">Menu Utama</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.produk.index') }}" class="{{ request()->routeIs('owner.produk.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam-fill"></i> Kelola Produk
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.kategori.index') }}" class="{{ request()->routeIs('owner.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill"></i> Kelola Kategori
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.stok.index') }}" class="{{ request()->routeIs('owner.stok.*') ? 'active' : '' }}">
                        <i class="bi bi-boxes"></i> Kelola Stok
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.pelanggan.index') }}" class="{{ request()->routeIs('owner.pelanggan.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> Kelola Pelanggan
                    </a>
                </li>

                <li class="sidebar-menu-label">Transaksi</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.pesanan.index') }}" class="{{ request()->routeIs('owner.pesanan.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i> Pesanan
                    </a>
                </li>

                <li class="sidebar-menu-label">Laporan</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.laporan.index') }}" class="{{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i> Laporan Penjualan
                    </a>
                </li>

                <li class="sidebar-menu-label">Sistem</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.activity-log.index') }}" class="{{ request()->routeIs('owner.activity-log.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Activity Log
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('owner.setting.index') }}" class="{{ request()->routeIs('owner.setting.*') ? 'active' : '' }}">
                        <i class="bi bi-gear-fill"></i> Setting Toko
                    </a>
                </li>

            @elseif($role === 'gudang')
                <li class="sidebar-menu-label">Menu Utama</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('gudang.dashboard') }}" class="{{ request()->routeIs('gudang.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('gudang.produk.index') }}" class="{{ request()->routeIs('gudang.produk.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam-fill"></i> Kelola Produk
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('gudang.kategori.index') }}" class="{{ request()->routeIs('gudang.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill"></i> Kelola Kategori
                    </a>
                </li>

                <li class="sidebar-menu-label">Gudang</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('gudang.stok.index') }}" class="{{ request()->routeIs('gudang.stok.index') ? 'active' : '' }}">
                        <i class="bi bi-boxes"></i> Kelola Stok
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('gudang.stok.riwayat') }}" class="{{ request()->routeIs('gudang.stok.riwayat') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Riwayat Stok
                    </a>
                </li>

                <li class="sidebar-menu-label">Transaksi</li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('gudang.pesanan.index') }}" class="{{ request()->routeIs('gudang.pesanan.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt"></i> Pesanan
                    </a>
                </li>
            @endif

            {{-- Logout --}}
            <li class="sidebar-menu-label">Akun</li>
            <li class="sidebar-menu-item">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #ef4444;">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </li>
        </ul>
    </aside>

    {{-- TOP NAVBAR --}}
    <nav class="main-navbar px-4">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle text-white" onclick="toggleSidebar()" title="Toggle Sidebar">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div>
                <h1 class="navbar-title mb-0 fs-5 fw-bold text-white">@yield('page-title', 'Dashboard')</h1>
                <small class="text-muted d-none d-sm-block" style="font-size:0.75rem;"><i class="bi bi-calendar3 me-1 text-primary"></i> {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</small>
            </div>
        </div>
        <div class="navbar-actions d-flex align-items-center gap-3">
            {{-- Quick Store Link --}}
            <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-none d-md-inline-flex align-items-center gap-1" target="_blank" title="Buka Toko Pelanggan">
                <i class="bi bi-shop text-emerald"></i> Lihat Toko
            </a>

            {{-- Notifications Dropdown --}}
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary rounded-circle p-2 position-relative" data-bs-toggle="dropdown" title="Notifikasi">
                    <i class="bi bi-bell fs-6"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-3 shadow-lg" style="width: 320px; background: #1E293B; border: 1px solid rgba(255,255,255,0.15);">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-secondary border-opacity-25">
                        <span class="fw-bold text-white fs-6"><i class="bi bi-bell-fill me-1 text-warning"></i> Notifikasi Sistem</span>
                        <span class="badge bg-primary rounded-pill">3 Baru</span>
                    </div>
                    <div class="d-flex flex-column gap-2" style="font-size:0.82rem;">
                        <a href="{{ route('owner.pesanan.index') }}" class="text-decoration-none text-light p-2 rounded hover-bg-dark d-flex gap-2">
                            <i class="bi bi-bag-check-fill text-emerald fs-5"></i>
                            <div>
                                <div class="fw-bold text-white">Pesanan Baru Masuk</div>
                                <div class="text-muted" style="font-size:0.74rem;">3 pesanan baru menunggu konfirmasi</div>
                            </div>
                        </a>
                        <a href="{{ route('owner.stok.index') }}" class="text-decoration-none text-light p-2 rounded hover-bg-dark d-flex gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
                            <div>
                                <div class="fw-bold text-white">Peringatan Stok Low</div>
                                <div class="text-muted" style="font-size:0.74rem;">Beberapa produk hampir habis</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Messages Dropdown --}}
            <div class="dropdown d-none d-sm-block">
                <button class="btn btn-sm btn-outline-secondary rounded-circle p-2 position-relative" data-bs-toggle="dropdown" title="Pesan Pelanggan">
                    <i class="bi bi-chat-left-text fs-6"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-3 shadow-lg" style="width: 280px; background: #1E293B; border: 1px solid rgba(255,255,255,0.15);">
                    <div class="fw-bold text-white fs-6 mb-2 pb-2 border-bottom border-secondary border-opacity-25"><i class="bi bi-chat-dots-fill me-1 text-primary"></i> Pesan Masuk</div>
                    <p class="text-muted small mb-0 text-center py-2">Tidak ada pesan baru saat ini.</p>
                </div>
            </div>

            {{-- User Profile Dropdown --}}
            <div class="navbar-user dropdown">
                <div class="d-flex align-items-center gap-2 cursor-pointer" data-bs-toggle="dropdown" style="cursor:pointer;">
                    <div class="navbar-user-avatar fw-bold text-white d-flex align-items-center justify-content-center rounded-circle" style="width:38px; height:38px; background: linear-gradient(135deg, #10B981 0%, #3B82F6 100%);">
                        {{ strtoupper(substr($user['nama'] ?? 'A', 0, 1)) }}
                    </div>
                    <div class="navbar-user-info d-none d-md-block">
                        <div class="navbar-user-name fw-bold text-white" style="font-size:0.85rem;">{{ $user['nama'] ?? 'Administrator' }}</div>
                        <div class="navbar-user-role text-muted" style="font-size:0.72rem;">{{ ucfirst($user['role'] ?? 'Owner POS') }}</div>
                    </div>
                    <i class="bi bi-chevron-down text-muted" style="font-size:0.7rem;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="background:#1E293B; border:1px solid rgba(255,255,255,0.15);">
                    <li><a class="dropdown-item text-white py-2" href="{{ route('owner.setting.index') }}"><i class="bi bi-gear me-2 text-primary"></i>Pengaturan Toko</a></li>
                    <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                    <li><a class="dropdown-item text-danger py-2" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-left me-2"></i>Logout Aplikasi
                    </a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="main-content">
        <div class="content-wrapper">
            {{-- Breadcrumb --}}
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif

            @yield('content')
        </div>
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    {{-- Custom JS --}}
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>
