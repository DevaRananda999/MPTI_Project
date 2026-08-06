<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Toko Sembako Nurbaya - Sembako Berkualitas, Harga Bersahabat</title>

    {{-- Google Fonts: Inter & Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0F172A;
            --bg-card: rgba(30, 41, 59, 0.85);
            --bg-card-hover: rgba(51, 65, 85, 0.9);
            --emerald: #10B981;
            --emerald-glow: rgba(16, 185, 129, 0.3);
            --gold: #F59E0B;
            --gold-glow: rgba(245, 158, 11, 0.25);
            --text-main: #FFFFFF;
            --text-muted: #CBD5E1;
            --border-glass: rgba(255, 255, 255, 0.12);
            --border-glow: rgba(16, 185, 129, 0.4);
        }

        .text-muted {
            color: #CBD5E1 !important;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Poppins', sans-serif;
        }

        /* Ambient Glow Background Spheres */
        .ambient-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            z-index: -1;
            pointer-events: none;
        }
        .glow-1 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.2) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            left: -100px;
        }
        .glow-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, rgba(0,0,0,0) 70%);
            top: 400px;
            right: -150px;
        }
        .glow-3 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, rgba(0,0,0,0) 70%);
            bottom: 200px;
            left: 20%;
        }

        /* Glassmorphism */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            background: var(--bg-card-hover);
            border-color: var(--border-glow);
            box-shadow: 0 10px 30px rgba(0, 200, 83, 0.15);
            transform: translateY(-5px);
        }

        /* Gradient Text & Buttons */
        .gradient-text-emerald {
            background: linear-gradient(135deg, #00E676 0%, #FFD54F 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gradient-text-gold {
            background: linear-gradient(135deg, #FFD54F 0%, #FF9100 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-crypto {
            background: linear-gradient(135deg, #10B981 0%, #3B82F6 100%);
            color: #FFFFFF;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            padding: 0.75rem 1.8rem;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.35);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-crypto:hover {
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(16, 185, 129, 0.5);
        }

        .btn-crypto-outline {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
            border: 1px solid var(--border-glass);
            border-radius: 50px;
            padding: 0.75rem 1.8rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-crypto-outline:hover {
            color: var(--gold);
            border-color: var(--gold);
            box-shadow: 0 0 20px var(--gold-glow);
            transform: translateY(-2px);
        }

        /* Navbar */
        .navbar-crypto {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-glass);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }
        .nav-link-crypto {
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.95rem;
            margin: 0 0.8rem;
            transition: color 0.3s ease;
            text-decoration: none;
        }
        .nav-link-crypto:hover {
            color: var(--emerald);
        }

        /* Badges */
        .pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0, 200, 83, 0.12);
            border: 1px solid rgba(0, 200, 83, 0.3);
            color: #00E676;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Countdown Timer */
        .timer-box {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 213, 79, 0.3);
            border-radius: 14px;
            padding: 10px 18px;
            text-align: center;
            min-width: 75px;
            box-shadow: 0 0 15px var(--gold-glow);
        }
        .timer-num {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--gold);
            line-height: 1;
        }
        .timer-unit {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* Stat Card */
        .stat-card {
            text-align: center;
            padding: 2rem 1.5rem;
            border-radius: 20px;
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #FFFFFF 0%, #00E676 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Accordion Custom */
        .crypto-accordion .accordion-item {
            background: var(--bg-card);
            border: 1px solid var(--border-glass);
            border-radius: 16px !important;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        .crypto-accordion .accordion-button {
            background: transparent;
            color: var(--text-main);
            font-weight: 600;
            box-shadow: none;
            padding: 1.25rem 1.5rem;
        }
        .crypto-accordion .accordion-button:not(.collapsed) {
            color: var(--emerald);
            background: rgba(0, 200, 83, 0.05);
        }
        .crypto-accordion .accordion-button::after {
            filter: invert(1);
        }
        .crypto-accordion .accordion-body {
            color: var(--text-muted);
            line-height: 1.7;
            font-size: 0.95rem;
            padding: 0 1.5rem 1.25rem 1.5rem;
        }

        /* Product Card Dark */
        .crypto-product-card {
            background: var(--bg-card);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.35s ease;
            position: relative;
        }
        .crypto-product-card:hover {
            border-color: var(--border-glow);
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 200, 83, 0.15);
        }
        .product-img-box {
            height: 180px;
            background: rgba(255, 255, 255, 0.02);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .product-img-box img {
            max-height: 140px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        .crypto-product-card:hover .product-img-box img {
            transform: scale(1.08);
        }

        /* Footer */
        footer {
            background: #0B1329;
            border-top: 1px solid var(--border-glass);
            padding: 4rem 0 2rem 0;
        }

        /* Floating Animation */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
            100% { transform: translateY(0px); }
        }
        .floating-element {
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>
<body>

    {{-- Ambient Background Glows --}}
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>
    <div class="ambient-glow glow-3"></div>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-crypto">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ route('landing') }}">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #00C853, #00B0FF); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 15px var(--emerald-glow);">
                    <i class="bi bi-shop text-white fs-5"></i>
                </div>
                <div>
                    <span class="fw-bold fs-5 tracking-wide" style="font-family:'Poppins',sans-serif;">TOKO NURBAYA</span>
                    <span class="d-block text-muted" style="font-size:0.68rem; letter-spacing:1px; margin-top:-3px;">MODERN GROCERY</span>
                </div>
            </a>

            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navCrypto">
                <i class="bi bi-list fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navCrypto">
                <ul class="navbar-menu navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link-crypto" href="#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link-crypto" href="#categories">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link-crypto" href="#products">Produk</a></li>
                    <li class="nav-item"><a class="nav-link-crypto" href="#flash-sale">Promo</a></li>
                    <li class="nav-item"><a class="nav-link-crypto" href="#features">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link-crypto" href="#faq">FAQ</a></li>
                </ul>

                <form action="{{ route('shop.index') }}" method="GET" class="d-none d-xl-flex me-3">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control bg-dark text-white border-secondary px-3" placeholder="Cari sembako..." style="border-radius: 20px 0 0 20px;">
                        <button type="submit" class="btn btn-crypto-outline border-secondary px-3" style="border-radius: 0 20px 20px 0;">
                            <i class="bi bi-search text-emerald"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    @if(session('user'))
                        @php $role = session('user.role'); @endphp
                        <a href="{{ route('shop.cart') }}" class="btn btn-crypto-outline px-3 py-2 fs-6 position-relative">
                            <i class="bi bi-cart3 text-emerald"></i> Keranjang
                        </a>
                        <a href="{{ match($role) { 'owner' => route('owner.dashboard'), 'gudang' => route('gudang.dashboard'), default => route('shop.index') } }}" class="btn btn-crypto">
                            <i class="bi bi-person-circle"></i> Akun Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-crypto-outline">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-crypto">
                            <i class="bi bi-person-plus"></i> Daftar
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section id="hero" class="py-5 my-lg-4 position-relative">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="pill-badge mb-3">
                        <i class="bi bi-patch-check-fill"></i> Sembako Fresh & Organik 100%
                    </div>
                    <h1 class="display-4 fw-extrabold mb-4" style="line-height: 1.2;">
                        Sembako Berkualitas, <br>
                        <span class="gradient-text-emerald">Harga Bersahabat.</span>
                    </h1>
                    <p class="lead text-muted mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                        Penuhi semua kebutuhan dapur keluarga Anda dengan produk pilihan terbaik, jaminan kesegaran utuh, dan pengiriman super kilat langsung sampai di depan pintu rumah.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="{{ route('shop.index') }}" class="btn btn-crypto fs-6">
                            <i class="bi bi-bag-check-fill fs-5"></i> Belanja Sekarang
                        </a>
                        <a href="#flash-sale" class="btn btn-crypto-outline fs-6">
                            <i class="bi bi-lightning-charge-fill text-warning"></i> Lihat Promo
                        </a>
                    </div>
                    <div class="d-flex align-items-center gap-4 pt-3 border-top border-secondary border-opacity-25">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-truck fs-4 text-emerald"></i>
                            <span class="small text-muted">Pengiriman 1 Jam</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check fs-4 text-warning"></i>
                            <span class="small text-muted">Garansi Kualitas</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative d-inline-block">
                        <div class="glass-card p-4 floating-element shadow-lg" style="max-width: 480px; margin: 0 auto; border-radius: 28px;">
                            <div class="position-relative rounded-4 overflow-hidden mb-3" style="background: linear-gradient(180deg, rgba(0,200,83,0.1) 0%, rgba(0,0,0,0.5) 100%);">
                                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=800&auto=format&fit=crop&q=80" alt="Sembako Premium" class="img-fluid rounded-4" style="max-height: 280px; width: 100%; object-fit: cover;">
                                <span class="position-absolute top-0 start-0 m-3 badge bg-danger fs-6 px-3 py-2 rounded-pill"><i class="bi bi-fire me-1"></i> Promo Terlaris</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center text-start">
                                <div>
                                    <h5 class="fw-bold mb-1 text-white">Paket Sembako Berkah</h5>
                                    <p class="small text-muted mb-0"><i class="bi bi-star-fill text-warning"></i> 4.9 (1.2k+ Terjual)</p>
                                </div>
                                <div class="text-end">
                                    <div class="fs-5 fw-bold text-emerald">Rp 125.000</div>
                                    <div class="small text-muted text-decoration-line-through">Rp 150.000</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATEGORIES SECTION --}}
    <section id="categories" class="py-5 position-relative">
        <div class="container">
            <div class="text-center mb-5">
                <div class="pill-badge mb-2"><i class="bi bi-grid-fill"></i> Pilihan Lengkap</div>
                <h2 class="fw-bold fs-2 text-white">Kategori Produk Sembako</h2>
                <p class="text-muted">Temukan kebutuhan harian Anda dengan mudah berdasarkan kategori</p>
            </div>

            <div class="row g-3">
                @php
                    if (!function_exists('getCategoryIconHelper')) {
                        function getCategoryIconHelper($name) {
                            $n = strtolower(trim((string)$name));
                            if (str_contains($n, 'sabun') || str_contains($n, 'deterg') || str_contains($n, 'pembersih')) {
                                return ['icon' => 'bi-sparkles', 'color' => '#06B6D4'];
                            }
                            if (str_contains($n, 'beras') || str_contains($n, 'tepung')) {
                                return ['icon' => 'bi-box-seam-fill', 'color' => '#10B981'];
                            }
                            if (str_contains($n, 'minyak')) {
                                return ['icon' => 'bi-droplet-fill', 'color' => '#F59E0B'];
                            }
                            if (str_contains($n, 'gula') || str_contains($n, 'garam')) {
                                return ['icon' => 'bi-flower1', 'color' => '#3B82F6'];
                            }
                            if (str_contains($n, 'mie')) {
                                return ['icon' => 'bi-cup-hot-fill', 'color' => '#EF4444'];
                            }
                            if (str_contains($n, 'susu') || str_contains($n, 'kopi')) {
                                return ['icon' => 'bi-cup-straw', 'color' => '#A855F7'];
                            }
                            if (str_contains($n, 'bumbu')) {
                                return ['icon' => 'bi-fire', 'color' => '#F97316'];
                            }
                            if (str_contains($n, 'minuman')) {
                                return ['icon' => 'bi-cup-fill', 'color' => '#06B6D4'];
                            }
                            if (str_contains($n, 'makanan') || str_contains($n, 'ringan') || str_contains($n, 'snack')) {
                                return ['icon' => 'bi-pie-chart-fill', 'color' => '#EAB308'];
                            }
                            if (str_contains($n, 'rumah') || str_contains($n, 'tangga')) {
                                return ['icon' => 'bi-house-heart-fill', 'color' => '#10B981'];
                            }
                            return ['icon' => 'bi-tag-fill', 'color' => '#10B981'];
                        }
                    }
                @endphp

                @foreach($categories as $catId => $cat)
                    @php 
                        $cName = $cat['nama'] ?? $catId; 
                        $iconInfo = getCategoryIconHelper($cName);
                    @endphp
                    <div class="col-xl-3 col-lg-3 col-md-4 col-6">
                        <a href="{{ route('shop.index', ['kategori' => $cName]) }}" class="text-decoration-none">
                            <div class="glass-card p-4 text-center h-100">
                                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background: #0F172A; border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.12);">
                                    <i class="bi {{ $iconInfo['icon'] }}" style="color: {{ $iconInfo['color'] }}; font-size: 1.35rem;"></i>
                                </div>
                                <h6 class="fw-semibold text-white mb-1" style="font-size: 0.95rem;">{{ $cName }}</h6>
                                <span class="small text-muted" style="font-size: 0.78rem;">Lihat Produk &rarr;</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FLASH SALE SECTION WITH COUNTDOWN --}}
    <section id="flash-sale" class="py-5 position-relative">
        <div class="container">
            <div class="glass-card p-4 p-lg-5" style="border: 1px solid rgba(255, 213, 79, 0.3); background: linear-gradient(135deg, rgba(17,24,39,0.95) 0%, rgba(11,15,25,0.9) 100%);">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                    <div>
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-2"><i class="bi bi-lightning-fill"></i> PROMO SPESIAL</span>
                        <h2 class="fw-bold fs-2 text-white mb-0">Flash Sale Hari Ini</h2>
                    </div>

                    {{-- Countdown Timer --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="text-end me-2 d-none d-sm-block">
                            <span class="small text-muted d-block">Berakhir Dalam</span>
                        </div>
                        <div class="timer-box"><div class="timer-num" id="cd-hours">04</div><div class="timer-unit">Jam</div></div>
                        <div class="fs-4 text-warning font-bold">:</div>
                        <div class="timer-box"><div class="timer-num" id="cd-mins">28</div><div class="timer-unit">Menit</div></div>
                        <div class="fs-4 text-warning font-bold">:</div>
                        <div class="timer-box"><div class="timer-num" id="cd-secs">45</div><div class="timer-unit">Detik</div></div>
                    </div>
                </div>

                {{-- Flash Sale Products Grid --}}
                <div class="row g-3">
                    @foreach($flashSaleProducts as $id => $p)
                        <div class="col-xl-3 col-lg-3 col-md-6 col-6">
                            <div class="crypto-product-card h-100 p-3">
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2 z-1">-15%</span>
                                <button class="btn btn-sm text-white-50 position-absolute top-0 end-0 m-2 z-1 p-1" title="Tambah ke Wishlist" onclick="this.querySelector('i').classList.toggle('bi-heart-fill'); this.querySelector('i').classList.toggle('text-danger');">
                                    <i class="bi bi-heart fs-5"></i>
                                </button>
                                <div class="product-img-box rounded-3 mb-3">
                                    @if(!empty($p['foto']))
                                        <img src="{{ $p['foto'] }}" alt="{{ $p['nama'] ?? '' }}">
                                    @else
                                        <i class="bi bi-box-seam text-muted fs-1"></i>
                                    @endif
                                </div>
                                <span class="small text-emerald fw-semibold d-block mb-1">{{ $p['kategori'] ?? 'Sembako' }}</span>
                                <h6 class="text-white fw-bold mb-2 text-truncate" title="{{ $p['nama'] ?? '' }}">{{ $p['nama'] ?? '-' }}</h6>
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <div class="fw-bold text-white fs-6">Rp {{ number_format($p['harga_jual'] ?? 0, 0, ',', '.') }}</div>
                                    <div class="small text-muted text-decoration-line-through">Rp {{ number_format(($p['harga_jual'] ?? 0) * 1.15, 0, ',', '.') }}</div>
                                </div>

                                {{-- Stock Progress Bar --}}
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1" style="font-size:0.75rem;">
                                        <span>Stok Terjual</span>
                                        <span class="text-warning fw-semibold">85%</span>
                                    </div>
                                    <div class="progress" style="height: 6px; background: rgba(255,255,255,0.1);">
                                        <div class="progress-bar bg-warning" style="width: 85%;"></div>
                                    </div>
                                </div>

                                <a href="{{ route('shop.produk.show', $id) }}" class="btn btn-crypto-outline w-100 text-center py-2 fs-6">
                                    <i class="bi bi-cart-plus me-1"></i> Beli
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURED PRODUCTS SECTION --}}
    <section id="products" class="py-5 position-relative">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <div class="pill-badge mb-2"><i class="bi bi-star-fill"></i> Pilihan Utama</div>
                    <h2 class="fw-bold fs-2 text-white mb-0">Produk Sembako Unggulan</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="btn btn-crypto-outline px-4 py-2 fs-6">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach($featuredProducts as $id => $p)
                    <div class="col-xl-3 col-lg-3 col-md-4 col-6">
                        <div class="crypto-product-card h-100 p-3">
                            <button class="btn btn-sm text-white-50 position-absolute top-0 end-0 m-2 z-1 p-1" title="Tambah ke Wishlist" onclick="this.querySelector('i').classList.toggle('bi-heart-fill'); this.querySelector('i').classList.toggle('text-danger');">
                                <i class="bi bi-heart fs-5"></i>
                            </button>
                            <div class="product-img-box rounded-3 mb-3">
                                @if(!empty($p['foto']))
                                    <img src="{{ $p['foto'] }}" alt="{{ $p['nama'] ?? '' }}">
                                @else
                                    <i class="bi bi-image text-muted fs-1"></i>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small text-emerald fw-semibold">{{ $p['kategori'] ?? 'Sembako' }}</span>
                                <span class="small text-warning"><i class="bi bi-star-fill me-1"></i>4.9</span>
                            </div>
                            <h6 class="text-white fw-bold mb-2 text-truncate" title="{{ $p['nama'] ?? '' }}">{{ $p['nama'] ?? '-' }}</h6>
                            <div class="fw-bold text-white fs-5 mb-3">
                                Rp {{ number_format($p['harga_jual'] ?? 0, 0, ',', '.') }}
                                <small class="text-muted fw-normal fs-6">/{{ $p['satuan'] ?? 'pcs' }}</small>
                            </div>

                            @if(session('user'))
                                <form action="{{ route('shop.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $id }}">
                                    <button type="submit" class="btn btn-crypto w-100 py-2 fs-6 justify-content-center">
                                        <i class="bi bi-cart-plus"></i> Tambah
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-crypto-outline w-100 py-2 fs-6 justify-content-center">
                                    <i class="bi bi-box-arrow-in-right"></i> Beli
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- STORE STATISTICS COUNTER --}}
    <section class="py-5 position-relative">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-6">
                    <div class="glass-card stat-card">
                        <div class="stat-number">100+</div>
                        <div class="text-muted fw-medium mt-1">Produk Lengkap</div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="glass-card stat-card">
                        <div class="stat-number">5.000+</div>
                        <div class="text-muted fw-medium mt-1">Pelanggan Setia</div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="glass-card stat-card">
                        <div class="stat-number">15K+</div>
                        <div class="text-muted fw-medium mt-1">Transaksi Sukses</div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="glass-card stat-card">
                        <div class="stat-number">99.8%</div>
                        <div class="text-muted fw-medium mt-1">Kepuasan Pelanggan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WHY CHOOSE US --}}
    <section id="features" class="py-5 position-relative">
        <div class="container">
            <div class="text-center mb-5">
                <div class="pill-badge mb-2"><i class="bi bi-shield-check"></i> Keunggulan Layanan</div>
                <h2 class="fw-bold fs-2 text-white">Mengapa Memilih Toko Nurbaya?</h2>
                <p class="text-muted">Komitmen kami memberikan pengalaman belanja terbaik untuk keluarga Anda</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:rgba(0,200,83,0.1);border-radius:20px;border:1px solid rgba(0,200,83,0.3);">
                            <i class="bi bi-truck fs-2 text-emerald"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2">Pengiriman 1 Jam</h5>
                        <p class="small text-muted mb-0">Pesanan Anda dikirim kilat dan langsung sampai ke depan rumah.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:rgba(255,213,79,0.1);border-radius:20px;border:1px solid rgba(255,213,79,0.3);">
                            <i class="bi bi-award fs-2 text-warning"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2">Garansi Kesegaran</h5>
                        <p class="small text-muted mb-0">Jaminan 100% ganti baru jika produk yang diterima cacat/rusak.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:rgba(0,176,255,0.1);border-radius:20px;border:1px solid rgba(0,176,255,0.3);">
                            <i class="bi bi-tags fs-2 text-info"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2">Harga Grosir</h5>
                        <p class="small text-muted mb-0">Harga langsung dari distributor utama tanpa perantara tambahan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;background:rgba(220,53,69,0.1);border-radius:20px;border:1px solid rgba(220,53,69,0.3);">
                            <i class="bi bi-wallet2 fs-2 text-danger"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2">Bayar di Tempat (COD)</h5>
                        <p class="small text-muted mb-0">Kemudahan transaksi transfer bank, E-Wallet, hingga bayar tunai COD.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS SECTION --}}
    <section class="py-5 position-relative">
        <div class="container">
            <div class="text-center mb-5">
                <div class="pill-badge mb-2"><i class="bi bi-chat-quote-fill"></i> Suara Pelanggan</div>
                <h2 class="fw-bold fs-2 text-white">Apa Kata Mereka?</h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:48px;height:48px;background:linear-gradient(135deg, #00C853, #00B0FF);border-radius:50%;display:flex;align-items:center;justify-content:center;" class="fw-bold text-white">
                                BR
                            </div>
                            <div>
                                <h6 class="fw-bold text-white mb-0">Bunda Rina</h6>
                                <small class="text-muted">Ibu Rumah Tangga</small>
                            </div>
                        </div>
                        <div class="text-warning mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="small text-muted mb-0">"Sangat membantu pas butuh minyak goreng dan beras mendadak. Pesan jam 10 pagi, jam 11 sudah sampai rumah! Sukses terus Toko Nurbaya."</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="glass-card p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:48px;height:48px;background:linear-gradient(135deg, #FFD54F, #FF9100);border-radius:50%;display:flex;align-items:center;justify-content:center;" class="fw-bold text-dark">
                                HP
                            </div>
                            <div>
                                <h6 class="fw-bold text-white mb-0">Haji Pakdhe</h6>
                                <small class="text-muted">Pemilik Warung Makan</small>
                            </div>
                        </div>
                        <div class="text-warning mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="small text-muted mb-0">"Harga grosirnya beneran murah dibanding toko sebelah. Cocok banget buat stok usaha kuliner saya. Kualitas berasnya pandan wangi asli."</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="glass-card p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:48px;height:48px;background:linear-gradient(135deg, #E040FB, #00E5FF);border-radius:50%;display:flex;align-items:center;justify-content:center;" class="fw-bold text-white">
                                ST
                            </div>
                            <div>
                                <h6 class="fw-bold text-white mb-0">Siti Nurhaliza</h6>
                                <small class="text-muted">Karyawan Swasta</small>
                            </div>
                        </div>
                        <div class="text-warning mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="small text-muted mb-0">"Tampilan websitunya keren banget kaya aplikasi modern, transaksi mulus tanpa ribet. Pengiriman cepat dan abang kurirnya ramah."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ SECTION --}}
    <section id="faq" class="py-5 position-relative">
        <div class="container" style="max-width: 840px;">
            <div class="text-center mb-5">
                <div class="pill-badge mb-2"><i class="bi bi-question-circle-fill"></i> Pertanyaan Umum</div>
                <h2 class="fw-bold fs-2 text-white">Pertanyaan Sering Diajukan (FAQ)</h2>
            </div>

            <div class="accordion crypto-accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            Bagaimana cara memesan sembako di Toko Nurbaya?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Anda cukup membuat akun/login, memilih barang sembako yang Anda butuhkan, masukkan ke keranjang belanja, dan lakukan checkout dengan mengisi alamat pengiriman serta metode pembayaran pilihan Anda.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Berapa lama waktu pengiriman pesanan?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Untuk area dalam kota, pengiriman dilakukan secara instan dalam kurun waktu 1 hingga 2 jam setelah pembayaran terkonfirmasi.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            Apakah bisa bayar di tempat (COD)?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Tentu! Kami menyediakan metode pembayaran Cash on Delivery (COD), Transfer Bank (BCA, BRI, Mandiri), dan juga E-Wallet.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer id="footer">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 text-white mb-3">
                        <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #00C853, #00B0FF); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-shop text-white fs-5"></i>
                        </div>
                        <span class="fw-bold fs-5" style="font-family:'Poppins',sans-serif;">TOKO NURBAYA</span>
                    </div>
                    <p class="small text-muted mb-4" style="line-height: 1.7;">
                        Penyedia kebutuhan sembako harian terlengkap, berkualitas tinggi dengan jaminan kesegaran dan pengiriman super kilat untuk keluarga Anda.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-crypto-outline p-2 px-3 rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-crypto-outline p-2 px-3 rounded-circle"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-crypto-outline p-2 px-3 rounded-circle"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-6">
                    <h6 class="fw-bold text-white mb-3">Navigasi</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><a href="#hero" class="text-reset text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#categories" class="text-reset text-decoration-none">Kategori</a></li>
                        <li class="mb-2"><a href="#products" class="text-reset text-decoration-none">Produk</a></li>
                        <li class="mb-2"><a href="#flash-sale" class="text-reset text-decoration-none">Flash Sale</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6">
                    <h6 class="fw-bold text-white mb-3">Bantuan</h6>
                    <ul class="list-unstyled small text-muted">
                        <li class="mb-2"><a href="#faq" class="text-reset text-decoration-none">FAQ</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-reset text-decoration-none">Halaman Login</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="text-reset text-decoration-none">Pendaftaran</a></li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <h6 class="fw-bold text-white mb-3">Berlangganan Promo</h6>
                    <p class="small text-muted mb-3">Dapatkan voucher diskon dan penawaran promo sembako menarik setiap minggu.</p>
                    <div class="input-group">
                        <input type="email" class="form-control bg-dark text-white border-secondary" placeholder="Email Anda..." style="border-radius: 50px 0 0 50px; padding-left: 1.2rem;">
                        <button class="btn btn-crypto" style="border-radius: 0 50px 50px 0;">Langganan</button>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-top border-secondary border-opacity-25 text-center small text-muted">
                &copy; 2026 Toko Sembako Nurbaya. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Countdown Timer Script --}}
    <script>
        function updateTimer() {
            const now = new Date();
            const end = new Date();
            end.setHours(23, 59, 59);

            const diff = Math.floor((end - now) / 1000);
            if (diff <= 0) return;

            const hours = Math.floor(diff / 3600);
            const mins = Math.floor((diff % 3600) / 60);
            const secs = diff % 60;

            document.getElementById('cd-hours').innerText = String(hours).padStart(2, '0');
            document.getElementById('cd-mins').innerText = String(mins).padStart(2, '0');
            document.getElementById('cd-secs').innerText = String(secs).padStart(2, '0');
        }
        setInterval(updateTimer, 1000);
        updateTimer();
    </script>
</body>
</html>
