@extends('layouts.app')

@section('content')
<style>
    .dashboard-title {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: -0.3px;
    }

    .welcome-badge {
        background: linear-gradient(120deg, #f0f4ff, #e8eefa);
        padding: 0.5rem 1.2rem;
        border-radius: 40px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #1e3c72;
        font-size: 0.9rem;
    }

    /* stat cards modern */
    .stat-card {
        background: white;
        border: none;
        border-radius: 24px;
        transition: all 0.25s ease;
        overflow: hidden;
        position: relative;
        cursor: default;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.2) !important;
    }

    .card-gradient-bg {
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 80%);
        border-radius: 0 0 0 60px;
        pointer-events: none;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        margin-bottom: 1rem;
        transition: 0.2s;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.05);
    }

    .stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: -1px;
        margin: 0.5rem 0 0.25rem;
        background: linear-gradient(135deg, #1f2b48, #2c3e66);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c7a91;
        margin-bottom: 0;
    }

    /* row spacing */
    .dashboard-grid {
        margin-top: 1.8rem;
    }

    /* custom colors per card */
    .icon-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .icon-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
    .icon-warning { background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); color: white; }
    .icon-info { background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%); color: white; }
    .icon-danger { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); color: white; }
    .icon-dark { background: linear-gradient(135deg, #2c3e50 0%, #1a1f2e 100%); color: white; }
    .icon-secondary { background: linear-gradient(135deg, #757f9a 0%, #d7dde8 100%); color: white; }
    .icon-royal { background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%); color: white; }
    .icon-teal { background: linear-gradient(135deg, #00c6fb 0%, #005bea 100%); color: white; }

    /* subtle animation on load */
    @keyframes fadeSlide {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    .stat-card {
        animation: fadeSlide 0.4s ease forwards;
        opacity: 0;
    }

    .stat-card:nth-child(1) { animation-delay: 0.02s; }
    .stat-card:nth-child(2) { animation-delay: 0.05s; }
    .stat-card:nth-child(3) { animation-delay: 0.08s; }
    .stat-card:nth-child(4) { animation-delay: 0.11s; }
    .stat-card:nth-child(5) { animation-delay: 0.14s; }
    .stat-card:nth-child(6) { animation-delay: 0.17s; }
    .stat-card:nth-child(7) { animation-delay: 0.20s; }
    .stat-card:nth-child(8) { animation-delay: 0.23s; }
    .stat-card:nth-child(9) { animation-delay: 0.26s; }
    .stat-card:nth-child(10) { animation-delay: 0.29s; }

    /* additional quick stats row */
    .insight-banner {
        background: white;
        border-radius: 20px;
        padding: 1rem 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 6px 14px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .insight-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .insight-dot {
        width: 10px;
        height: 10px;
        border-radius: 10px;
        background: #2a5298;
    }

    @media (max-width: 768px) {
        .stat-value { font-size: 1.6rem; }
        .dashboard-title { font-size: 1.4rem; }
        .stat-icon { width: 48px; height: 48px; font-size: 1.2rem; }
    }
</style>

<div class="container py-3">
    <!-- Header section with gradient accent -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
           <div class="d-flex align-items-center gap-3">
    
    <img src="{{ asset('images/logo_hkbp.jpeg') }}" 
         alt="Logo Gereja"
         width="55"
         height="55"
         style="
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
         ">

    <div>
        <h1 class="dashboard-title mb-1">
            Sistem Informasi Gereja
        </h1>

        <div class="welcome-badge mt-2">
            <i class="bi bi-person-circle"></i> 
            Selamat datang kembali, 
            <strong>{{ session('user')->name ?? 'Administrator' }}</strong>
        </div>
    </div>

</div>
        </div>
        <div class="mt-2 mt-sm-0">
            <span class="badge bg-light text-dark px-3 py-2 shadow-sm rounded-pill">
                <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <!-- Statistic Cards Grid -->
    <div class="row g-4 dashboard-grid">
        <!-- Jemaat -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-primary">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Jumlah Jemaat</h5>
                    <div class="stat-value">{{ number_format($jumlahJemaat ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-graph-up"></i> +2% dari bulan lalu</small>
                </div>
            </div>
        </div>

        <!-- Keluarga -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-success">
                        <i class="bi bi-house-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Keluarga</h5>
                    <div class="stat-value">{{ number_format($jumlahKeluarga ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-building"></i> Aktif terdaftar</small>
                </div>
            </div>
        </div>

        <!-- Sektor -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-warning">
                        <i class="bi bi-diagram-3-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Sektor</h5>
                    <div class="stat-value">{{ number_format($jumlahSektor ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-pin-map"></i> Area pelayanan</small>
                </div>
            </div>
        </div>

        <!-- Baptisan -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-info">
                        <i class="bi bi-droplet-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Baptisan</h5>
                    <div class="stat-value">{{ number_format($jumlahBaptisan ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-calendar-check"></i> Tahun ini</small>
                </div>
            </div>
        </div>

        <!-- Sidi -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-royal">
                        <i class="bi bi-person-check-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Sidi</h5>
                    <div class="stat-value">{{ number_format($jumlahSidi ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-star-fill"></i> Jemaat tetap</small>
                </div>
            </div>
        </div>

        <!-- Kematian -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-dark">
                        <i class="bi bi-heartbreak-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Kematian</h5>
                    <div class="stat-value">{{ number_format($jumlahKematian ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-clock-history"></i> Periode ini</small>
                </div>
            </div>
        </div>

        <!-- Persembahan -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-success">
                        <i class="bi bi-cash-stack fs-2"></i>
                    </div>
                    <h5 class="stat-label">Persembahan</h5>
                    <div class="stat-value"> {{ number_format($jumlahPersembahan ?? 0, 0, ',', '.') }}</div>
                    <small class="text-muted"><i class="bi bi-graph-up"></i> Total kas masuk</small>
                </div>
            </div>
        </div>

        <!-- Pernikahan -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-danger">
                        <i class="bi bi-heart-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Pernikahan</h5>
                    <div class="stat-value">{{ number_format($jumlahPernikahan ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-ring-fill"></i> Tercatat</small>
                </div>
            </div>
        </div>

        <!-- Pendeta -->
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card stat-card shadow-lg border-0 h-100">
                <div class="card-gradient-bg"></div>
                <div class="card-body p-3 p-xl-4">
                    <div class="stat-icon icon-secondary">
                        <i class="bi bi-person-badge-fill fs-2"></i>
                    </div>
                    <h5 class="stat-label">Pendeta</h5>
                    <div class="stat-value">{{ number_format($jumlahPendeta ?? 0) }}</div>
                    <small class="text-muted"><i class="bi bi-crosshair"></i> Pelayan firman</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick insight & action bar (optional but modern) -->
    <div class="insight-banner mt-4">
        <div class="insight-item">
            <div class="insight-dot" style="background: #2a5298;"></div>
            <span>📈 Total jemaat aktif: <strong>{{ $jumlahJemaat ?? 0 }}</strong> jiwa</span>
        </div>
        <div class="insight-item">
            <div class="insight-dot" style="background: #11998e;"></div>
            <span>⛪ Keluarga binaan: <strong>{{ $jumlahKeluarga ?? 0 }}</strong> KK</span>
        </div>
        <div class="insight-item">
            <i class="bi bi-arrow-repeat text-muted"></i>
            <span>Update terakhir: hari ini</span>
        </div>
        <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-download"></i> Laporan
        </a>
    </div>

</div>
@endsection