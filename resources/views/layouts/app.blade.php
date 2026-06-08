<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GeoSales') — Kunjungan Toko</title>

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --gs-primary:     #1A56DB;
            --gs-primary-dk:  #1042A8;
            --gs-success:     #057A55;
            --gs-danger:      #C81E1E;
            --gs-warning:     #92400E;
            --gs-sidebar-bg:  #0F172A;
            --gs-sidebar-w:   240px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F8FAFC;
            color: #1E293B;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--gs-sidebar-w);
            background: var(--gs-sidebar-bg);
            display: flex; flex-direction: column;
            z-index: 1040;
            transition: transform .25s;
        }

        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--gs-primary);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 18px; flex-shrink: 0;
        }

        .sidebar-brand-text { color: #fff; font-weight: 700; font-size: 15px; line-height: 1.2; }
        .sidebar-brand-sub  { color: rgba(255,255,255,.45); font-size: 11px; font-weight: 400; }

        .sidebar-nav { padding: 1rem 0; flex: 1; overflow-y: auto; }

        .sidebar-section {
            padding: 0 1rem .25rem;
            font-size: 10px; font-weight: 600; letter-spacing: .8px;
            color: rgba(255,255,255,.3); text-transform: uppercase;
            margin-top: .75rem;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: .6rem 1.25rem;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: 13.5px; font-weight: 500;
            border-radius: 8px;
            margin: 1px .75rem;
            transition: all .15s;
        }

        .sidebar-link i { font-size: 17px; flex-shrink: 0; }
        .sidebar-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar-link.active { background: var(--gs-primary); color: #fff; }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.08);
            font-size: 11px; color: rgba(255,255,255,.3);
        }

        /* ── Main content ── */
        #main {
            margin-left: var(--gs-sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            padding: .75rem 2rem;
            display: flex; align-items: center; gap: 12px;
            position: sticky; top: 0; z-index: 100;
        }

        .topbar-title { font-weight: 700; font-size: 16px; }
        .topbar-sub   { color: #64748B; font-size: 12px; }

        .content { padding: 2rem; flex: 1; }

        /* ── Cards ── */
        .gs-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            overflow: hidden;
        }

        .gs-card-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #F1F5F9;
            display: flex; align-items: center; gap: 10px;
        }

        .gs-card-header h5 { margin: 0; font-weight: 600; font-size: 14px; }
        .gs-card-header i  { font-size: 18px; color: var(--gs-primary); }
        .gs-card-body      { padding: 1.5rem; }

        /* ── Inputs ── */
        .form-control, .form-select {
            font-size: 13px;
            border-color: #CBD5E1;
            border-radius: 8px;
            padding: .5rem .75rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--gs-primary);
            box-shadow: 0 0 0 3px rgba(26,86,219,.12);
        }
        .form-label { font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }

        /* ── Buttons ── */
        .btn { font-size: 13px; font-weight: 600; border-radius: 8px; }
        .btn-primary   { background: var(--gs-primary); border-color: var(--gs-primary); }
        .btn-primary:hover { background: var(--gs-primary-dk); border-color: var(--gs-primary-dk); }

        /* ── Badges ── */
        .badge-diterima { background: #DCFCE7; color: #166534; }
        .badge-ditolak  { background: #FEE2E2; color: #991B1B; }

        /* ── Geoloc status ── */
        .geo-status {
            border-radius: 10px;
            padding: .625rem 1rem;
            font-size: 12.5px;
            display: flex; align-items: center; gap: 8px;
        }

        .geo-status.scanning { background: #EFF6FF; color: #1E40AF; border: 1px solid #BFDBFE; }
        .geo-status.done     { background: #F0FDF4; color: #166534; border: 1px solid #BBF7D0; }
        .geo-status.error    { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; }

        /* ── Verdict ── */
        .verdict-card {
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            display: flex; align-items: flex-start; gap: 14px;
        }
        .verdict-card.accept { background: #F0FDF4; border: 1.5px solid #86EFAC; }
        .verdict-card.reject { background: #FEF2F2; border: 1.5px solid #FCA5A5; }
        .verdict-icon { font-size: 28px; line-height: 1; margin-top: 2px; }
        .verdict-card.accept .verdict-icon { color: #16A34A; }
        .verdict-card.reject .verdict-icon { color: #DC2626; }
        .verdict-title { font-weight: 700; font-size: 15px; }
        .verdict-card.accept .verdict-title { color: #15803D; }
        .verdict-card.reject .verdict-title { color: #B91C1C; }
        .verdict-sub { font-size: 12.5px; color: #64748B; margin-top: 4px; }

        /* ── Result KV list ── */
        .kv-list { font-size: 13px; }
        .kv-list .kv-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .kv-list .kv-row:last-child { border-bottom: none; }
        .kv-list .kv-label { color: #64748B; }
        .kv-list .kv-value { font-weight: 600; color: #1E293B; }

        /* ── Scanner area ── */
        .scanner-area {
            border: 2px dashed #CBD5E1;
            border-radius: 14px;
            padding: 1.75rem;
            background: #F8FAFC;
            text-align: center;
        }

        /* ── Table ── */
        .gs-table { font-size: 13px; }
        .gs-table thead th {
            background: #F8FAFC;
            color: #64748B;
            font-weight: 600;
            font-size: 11px;
            letter-spacing: .4px;
            text-transform: uppercase;
            border-bottom: 1px solid #E2E8F0;
            padding: .75rem 1rem;
        }
        .gs-table tbody td { padding: .75rem 1rem; vertical-align: middle; }
        .gs-table tbody tr:hover td { background: #F8FAFC; }

        /* ── Mono ── */
        .mono { font-family: 'JetBrains Mono', monospace; font-size: 12px; }

        /* ── Spinner pulse ── */
        .spin { animation: spin 1s linear infinite; display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main { margin-left: 0; }
            .content { padding: 1.25rem; }
        }

        /* ── Print page ── */
        @media print {
            #sidebar, .topbar, .no-print { display: none !important; }
            #main { margin-left: 0; }
        }
    </style>

    @stack('head')
</head>
<body>

{{-- ═══ SIDEBAR ═══ --}}
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="bi bi-geo-alt-fill"></i></div>
        <div>
            <div class="sidebar-brand-text">GeoSales</div>
            <div class="sidebar-brand-sub">Manajemen Kunjungan</div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="sidebar-section">Menu Utama</div>

        <a href="{{ route('kunjungan.index') }}"
           class="sidebar-link {{ request()->routeIs('kunjungan.*') ? 'active' : '' }}">
            <i class="bi bi-shop-window"></i>
            Kunjungan Toko
        </a>

        <a href="{{ route('toko.index') }}"
           class="sidebar-link {{ request()->routeIs('toko.*') ? 'active' : '' }}">
            <i class="bi bi-building-fill"></i>
            Daftar Toko
        </a>
    </div>

    <div class="sidebar-footer">
        <div>Threshold default: <strong>300 m</strong></div>
        <div style="margin-top:2px">Formula: Haversine</div>
    </div>
</nav>

{{-- ═══ MAIN ═══ --}}
<div id="main">
    <div class="topbar">
        {{-- Mobile toggle --}}
        <button class="btn btn-sm btn-outline-secondary d-md-none me-1" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-sub">@yield('page-sub', '')</div>
        </div>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="badge bg-light text-secondary border" id="topbar-clock" style="font-size:11px;font-family:monospace"></span>
        </div>
    </div>

    <div class="content">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-3" role="alert"
                 style="background:#F0FDF4;color:#166534;border-left:4px solid #22C55E !important">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Clock
    function updateClock() {
        const now = new Date();
        document.getElementById('topbar-clock').textContent =
            now.toLocaleTimeString('id-ID') + ' — ' + now.toLocaleDateString('id-ID', {weekday:'short',day:'numeric',month:'short',year:'numeric'});
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Mobile sidebar toggle
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('open');
    });

    /**
     * ─────────────────────────────────────────────────────────────
     * getAccuratePosition — Lampiran 1 (dimodifikasi)
     * Terus watchPosition sampai accuracy ≤ targetAccuracy atau
     * maxWait ms habis, kembalikan posisi terbaik yang ada.
     * ─────────────────────────────────────────────────────────────
     */
    function getAccuratePosition(targetAccuracy = 50, maxWait = 20000) {
        return new Promise((resolve, reject) => {
            let bestResult = null;
            const startTime = Date.now();

            const watchId = navigator.geolocation.watchPosition(
                (position) => {
                    const acc = position.coords.accuracy;

                    if (!bestResult || acc < bestResult.coords.accuracy) {
                        bestResult = position;
                    }

                    if (acc <= targetAccuracy) {
                        navigator.geolocation.clearWatch(watchId);
                        resolve(bestResult);
                        return;
                    }

                    if (Date.now() - startTime >= maxWait) {
                        navigator.geolocation.clearWatch(watchId);
                        if (bestResult) resolve(bestResult);
                        else reject(new Error('Timeout, tidak dapat posisi.'));
                    }
                },
                (error) => {
                    navigator.geolocation.clearWatch(watchId);
                    reject(error);
                },
                { enableHighAccuracy: true, maximumAge: 0, timeout: maxWait }
            );
        });
    }

    window.getAccuratePosition = getAccuratePosition;

    /**
     * Helper: tampilkan status geoloc di elemen tertentu
     */
    window.setGeoStatus = function(elId, state, msg) {
        const el = document.getElementById(elId);
        if (!el) return;
        el.style.display = 'flex';
        el.className = 'geo-status ' + state;
        const icon = {
            scanning: '<i class="bi bi-arrow-repeat spin me-1"></i>',
            done:     '<i class="bi bi-check-circle-fill me-1"></i>',
            error:    '<i class="bi bi-exclamation-triangle-fill me-1"></i>',
        }[state] || '';
        el.innerHTML = icon + msg;
    };

    /**
     * Helper: isi field lat/lng/acc, lalu update status
     */
    window.fillGeoFields = function(latId, lngId, accId, statusId) {
        setGeoStatus(statusId, 'scanning', 'Mengambil posisi GPS terbaik (target ≤ 50 m)…');
        getAccuratePosition(50, 20000)
            .then(pos => {
                document.getElementById(latId).value = pos.coords.latitude.toFixed(6);
                document.getElementById(lngId).value = pos.coords.longitude.toFixed(6);
                document.getElementById(accId).value = pos.coords.accuracy.toFixed(1);
                setGeoStatus(statusId, 'done', 'Lokasi berhasil. Accuracy: ' + pos.coords.accuracy.toFixed(1) + ' m');
            })
            .catch(err => {
                setGeoStatus(statusId, 'error', 'Gagal mengambil lokasi: ' + (err.message || err.code));
            });
    };
</script>

@stack('scripts')
</body>
</html>
