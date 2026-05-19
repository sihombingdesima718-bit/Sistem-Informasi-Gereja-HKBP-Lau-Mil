<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gereja App | Sistem Informasi Gereja</title>

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f0f2f8;
            overflow-x: hidden;
        }

        /* MODERN SIDEBAR - GRADIENT + GLASS EFFECT */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* SIDEBAR STYLED */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            flex-shrink: 0;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
            box-shadow: 8px 0 24px rgba(0, 0, 0, 0.08);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* custom scrollbar sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: #1e293b;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
        }

        /* Branding area with logo */
        .brand {
            padding: 1.5rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 1rem;
        }
        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            padding: 4px;
        }
        .brand-icon {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 6px 12px -6px rgba(59,130,246,0.4);
        }
        .brand h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.2px;
            background: linear-gradient(120deg, #fff, #a5b4fc);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            line-height: 1.2;
        }
        .brand small {
            font-size: 0.6rem;
            opacity: 0.7;
            display: block;
            margin-top: 2px;
        }

        /* navigation menu */
        .nav-section {
            flex: 1;
            padding: 0.5rem 0 1rem 0;
        }
        .nav-item {
            margin: 2px 12px;
            border-radius: 14px;
            transition: all 0.2s;
        }
        .nav-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0.7rem 1rem;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            border-radius: 14px;
            transition: all 0.2s;
        }
        .nav-item a i {
            width: 24px;
            font-size: 1.2rem;
            text-align: center;
        }
        .nav-item:hover a {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }
        .nav-item.active {
            background: linear-gradient(95deg, #3b82f6, #8b5cf6);
            box-shadow: 0 8px 16px -6px rgba(59, 130, 246, 0.35);
        }
        .nav-item.active a {
            color: white;
            font-weight: 600;
        }
        .nav-item.active i {
            color: white;
        }

        /* divider */
        .divider {
            margin: 1rem 1.2rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* logout special */
        .logout-item {
            margin-top: auto;
            margin-bottom: 1.5rem;
        }
        .logout-item a {
            color: #f87171;
        }
        .logout-item a:hover {
            background: rgba(248, 113, 113, 0.15);
            color: #ff9f9f;
        }

        /* MAIN CONTENT AREA */
        .content {
            flex: 1;
            padding: 1.8rem 2rem;
            background: #f8fafc;
            min-width: 0;
            overflow-x: auto;
        }

        /* top bar (optional subtle) */
        .top-bar {
            background: white;
            border-radius: 24px;
            padding: 0.8rem 1.5rem;
            margin-bottom: 1.8rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border: 1px solid #eef2ff;
        }
        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.3px;
            margin: 0;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f1f5f9;
            padding: 6px 18px 6px 12px;
            border-radius: 60px;
        }
        .user-avatar {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Responsive : menjadi toggle friendly (mobile) */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                position: fixed;
                transform: translateX(-100%);
                transition: 0.2s ease;
                z-index: 1050;
                height: 100%;
            }
            .sidebar.open {
                width: 260px;
                transform: translateX(0);
            }
            .content {
                padding: 1rem;
            }
            .menu-toggle {
                display: block;
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 1060;
                background: #3b82f6;
                border: none;
                width: 48px;
                height: 48px;
                border-radius: 40px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                color: white;
                font-size: 1.4rem;
            }
            .brand h4 {
                font-size: 0.95rem;
            }
            .brand-logo {
                width: 36px;
                height: 36px;
            }
        }
        @media (min-width: 769px) {
            .menu-toggle {
                display: none;
            }
        }

        /* card animation & modern touches (universal) */
        .card-modern {
            background: white;
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
            transition: 0.2s;
        }
        footer small {
            opacity: 0.6;
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <!-- Sidebar dengan logo dan brand -->
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo_hkbp.jpeg') }}" 
                 alt="Logo HKBP" 
                 class="brand-logo"
                 onerror="this.src='https://placehold.co/48x48?text=HKBP'">
            <div>
                <h4>HKBP LAU MIL</h4>
                <small>Sistem Informasi Gereja</small>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
                <a href="/dashboard">
                    <i class="bi bi-graph-up"></i> <span>Dashboard</span>
                </a>
            </div>

            <div class="nav-item {{ Request::is('jemaat*') ? 'active' : '' }}">
                <a href="/jemaat"><i class="bi bi-people-fill"></i> <span>Jemaat</span></a>
            </div>

            <div class="nav-item {{ Request::is('keluarga*') ? 'active' : '' }}">
                <a href="/keluarga"><i class="bi bi-house-fill"></i> <span>Keluarga</span></a>
            </div>

            <div class="nav-item {{ Request::is('sektor*') ? 'active' : '' }}">
                <a href="/sektor"><i class="bi bi-diagram-3-fill"></i> <span>Sektor</span></a>
            </div>

            <div class="nav-item {{ Request::is('baptisan*') ? 'active' : '' }}">
                <a href="/baptisan"><i class="bi bi-droplet-fill"></i> <span>Baptisan</span></a>
            </div>

            <div class="nav-item {{ Request::is('sidi*') ? 'active' : '' }}">
                <a href="/sidi"><i class="bi bi-person-check-fill"></i> <span>Sidi</span></a>
            </div>

            <div class="nav-item {{ Request::is('pernikahan*') ? 'active' : '' }}">
                <a href="/pernikahan"><i class="bi bi-heart-fill"></i> <span>Pernikahan</span></a>
            </div>

            <div class="nav-item {{ Request::is('kematian*') ? 'active' : '' }}">
                <a href="/kematian"><i class="bi bi-heartbreak-fill"></i> <span>Kematian</span></a>
            </div>

            <div class="nav-item {{ Request::is('pendeta*') ? 'active' : '' }}">
                <a href="/pendeta"><i class="bi bi-person-badge-fill"></i> <span>Pendeta</span></a>
            </div>
            
            <div class="nav-item {{ Request::is('persembahan*') ? 'active' : '' }}">
                <a href="/persembahan"><i class="bi bi-cash-stack"></i> <span>Persembahan</span></a>
            </div>
        </div>

        <div class="divider"></div>

        <div class="nav-section logout-item">
            <div class="nav-item">
                <a href="/logout" class="text-danger">
                    <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT with elegant top bar -->
    <div class="content">
        <div class="top-bar">
            <h5 class="page-title">
                <i class="bi bi-grid-3x3-gap-fill me-2" style="color:#3b82f6;"></i> 
                @yield('page_title', 'Panel Kontrol')
            </h5>
            <div class="user-info">
                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <span class="fw-semibold">{{ session('user')->name ?? 'Administrator' }}</span>
                    <small class="d-block text-muted" style="font-size: 0.7rem;">Admin Gereja</small>
                </div>
            </div>
        </div>

        <!-- Dynamic content dari child view -->
        @yield('content')
        
        <!-- footer tipis -->
        <footer class="mt-5 pt-3 text-center text-muted small border-top">
            <i class="bi bi-church"></i> Sistem Informasi Gereja HKBP Lau Mil &nbsp;|&nbsp; v2.0 &nbsp;|&nbsp; Dikelola oleh Admin
        </footer>
    </div>
</div>

<!-- Mobile toggle button -->
<button class="menu-toggle btn btn-primary rounded-circle shadow" id="mobileMenuToggle">
    <i class="bi bi-list"></i>
</button>

<script>
    // Mobile sidebar toggle
    const toggleBtn = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
        // Close sidebar ketika klik di luar (opsional)
        document.addEventListener('click', function(event) {
            const isClickInside = sidebar.contains(event.target) || toggleBtn.contains(event.target);
            if (!isClickInside && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
            }
        });
    }

    // aktifkan active state berdasarkan url (bootstrap tidak diperlukan, sudah inline)
    // small: handle highlight for child routes (sudah pakai Request::is di blade)
</script>

<!-- Optional: Bootstrap JS bundle for any component, but not mandatory -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>