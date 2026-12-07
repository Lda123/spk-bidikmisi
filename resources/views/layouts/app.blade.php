<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'SPK Bidikmisi') — UNTAN</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    :root {
      --brand-primary: #4d6bff;
      --brand-primary-soft: #eef1ff;
      --brand-green: #22c55e;
      --brand-green-soft: #e7f9ee;
      --brand-yellow: #fbbf24;
      --brand-yellow-soft: #fef6dd;
      --brand-purple: #8b5cf6;
      --brand-pink: #ec4899;
      --brand-dark: #1a1d29;
      --brand-text: #2d3348;
      --brand-muted: #7c839a;
      --brand-bg: #f6f7fb;
      --brand-border: #e8eaf1;
      --radius-sm: 10px;
      --radius-md: 14px;
      --shadow-sm: 0 1px 2px rgba(16, 24, 40, 0.04);
    }

    * { box-sizing: border-box; }
    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--brand-bg);
      color: var(--brand-text);
      font-size: 14px;
      -webkit-font-smoothing: antialiased;
    }

    /* ===== Layout ===== */
    .app-wrapper { display: flex; min-height: 100vh; }

    /* ===== Sidebar ===== */
    .sidebar {
      width: 270px;
      background: #fff;
      border-right: 1px solid var(--brand-border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; left: 0;
      height: 100vh;
      z-index: 100;
      transition: transform .3s ease;
    }
    .sidebar-brand {
      padding: 24px 22px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid var(--brand-border);
    }
    .brand-logo {
      width: 42px; height: 42px;
      border-radius: 12px;
      background: linear-gradient(135deg, #4d6bff 0%, #8b5cf6 100%);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-weight: 800; font-size: 18px;
      box-shadow: 0 6px 16px rgba(77, 107, 255, 0.35);
    }
    .brand-text { line-height: 1.15; }
    .brand-text strong { display: block; font-size: 15px; font-weight: 800; color: var(--brand-dark); }
    .brand-text small { color: var(--brand-muted); font-size: 11px; font-weight: 500; }

    .sidebar-nav {
      flex: 1;
      padding: 14px;
      overflow-y: auto;
    }
    .nav-label {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .09em;
      color: var(--brand-muted);
      padding: 14px 12px 6px;
    }
    .sidebar-nav a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 12px;
      border-radius: var(--radius-sm);
      color: var(--brand-text);
      text-decoration: none;
      font-weight: 500;
      font-size: 13.5px;
      margin-bottom: 2px;
      transition: all .15s ease;
    }
    .sidebar-nav a i { font-size: 17px; color: var(--brand-muted); transition: color .15s; }
    .sidebar-nav a:hover { background: var(--brand-primary-soft); color: var(--brand-primary); }
    .sidebar-nav a:hover i { color: var(--brand-primary); }
    .sidebar-nav a.active {
      background: var(--brand-primary);
      color: #fff;
      box-shadow: 0 6px 14px rgba(77, 107, 255, 0.28);
    }
    .sidebar-nav a.active i { color: #fff; }

    .sidebar-footer {
      padding: 14px;
      border-top: 1px solid var(--brand-border);
    }
    .sidebar-footer form button {
      width: 100%;
      background: #fff;
      border: 1px solid var(--brand-border);
      color: var(--brand-text);
      padding: 10px;
      border-radius: var(--radius-sm);
      font-weight: 600;
      font-size: 13px;
      display: flex; align-items: center; justify-content: center; gap: 8px;
      transition: all .15s;
      font-family: inherit;
    }
    .sidebar-footer form button:hover {
      background: #fee2e2;
      border-color: #fecaca;
      color: #b91c1c;
    }

    /* ===== Main ===== */
    .main-wrapper {
      flex: 1;
      margin-left: 270px;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .topbar {
      background: #fff;
      border-bottom: 1px solid var(--brand-border);
      padding: 16px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .page-title { font-size: 20px; font-weight: 800; color: var(--brand-dark); margin: 0; letter-spacing: -0.01em; }
    .page-subtitle { font-size: 12.5px; color: var(--brand-muted); margin: 2px 0 0; }

    .topbar-user {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 5px 6px 5px 16px;
      border-radius: 30px;
      background: var(--brand-bg);
    }
    .topbar-user .avatar {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, #fbbf24, #ec4899);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-weight: 800; font-size: 14px;
    }
    .topbar-user .user-info { line-height: 1.1; }
    .topbar-user .user-info strong { display: block; font-size: 12.5px; color: var(--brand-dark); }
    .topbar-user .user-info small { font-size: 10.5px; color: var(--brand-muted); }

    .content-area {
      padding: 28px 32px 40px;
      flex: 1;
    }

    /* ===== Components ===== */
    .card {
      border: 1px solid var(--brand-border);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-sm);
      background: #fff;
    }
    .card-body { padding: 20px; }

    .btn { border-radius: var(--radius-sm); font-weight: 600; font-size: 13.5px; padding: 9px 18px; transition: all .15s; font-family: inherit; }
    .btn-primary { background: var(--brand-primary); border-color: var(--brand-primary); }
    .btn-primary:hover { background: #3a58e0; border-color: #3a58e0; transform: translateY(-1px); box-shadow: 0 6px 14px rgba(77, 107, 255, .3); }
    .btn-success { background: var(--brand-green); border-color: var(--brand-green); }
    .btn-success:hover { background: #16a34a; border-color: #16a34a; transform: translateY(-1px); }
    .btn-warning { background: var(--brand-yellow); border-color: var(--brand-yellow); color: #6b4500; }
    .btn-warning:hover { background: #f59e0b; border-color: #f59e0b; color: #fff; }
    .btn-danger { background: #ef4444; border-color: #ef4444; }
    .btn-danger:hover { background: #dc2626; border-color: #dc2626; }
    .btn-outline-primary { color: var(--brand-primary); border: 1.5px solid var(--brand-primary); background: transparent; }
    .btn-outline-primary:hover { background: var(--brand-primary); border-color: var(--brand-primary); color: #fff; }
    .btn-sm { padding: 5px 12px; font-size: 12.5px; border-radius: 8px; }
    .btn-light { background: #f1f3f9; border-color: #f1f3f9; color: var(--brand-text); }

    .form-control, .form-select {
      border-radius: var(--radius-sm);
      border: 1.5px solid var(--brand-border);
      padding: 10px 14px;
      font-size: 13.5px;
      font-family: inherit;
      transition: all .15s;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--brand-primary);
      box-shadow: 0 0 0 4px rgba(77, 107, 255, .12);
      outline: none;
    }
    .form-label { font-weight: 600; font-size: 13px; color: var(--brand-text); margin-bottom: 6px; }
    .form-control-sm { padding: 6px 10px; font-size: 12.5px; }

    .table {
      color: var(--brand-text);
      font-size: 13.5px;
      margin-bottom: 0;
    }
    .table > :not(caption) > * > * { padding: 12px 14px; border-bottom-color: var(--brand-border); vertical-align: middle; }
    .table thead th {
      background: #fafbfd;
      color: var(--brand-muted);
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      border-bottom: 1px solid var(--brand-border);
    }
    .table-hover tbody tr:hover { background: #fafbff; }

    .badge {
      font-weight: 600;
      font-size: 11px;
      padding: 5px 10px;
      border-radius: 20px;
      letter-spacing: .02em;
    }
    .badge.bg-success { background: var(--brand-green-soft) !important; color: #15803d; }
    .badge.bg-warning { background: var(--brand-yellow-soft) !important; color: #92400e; }
    .badge.bg-danger  { background: #fee2e2 !important; color: #b91c1c; }
    .badge.bg-secondary { background: #f1f3f9 !important; color: var(--brand-muted); }

    .alert {
      border-radius: var(--radius-sm);
      border: 1px solid transparent;
      font-size: 13.5px;
      padding: 14px 18px;
    }
    .alert-success { background: var(--brand-green-soft); color: #15803d; border-color: #bbf7d0; }
    .alert-danger  { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

    .pagination {
      --bs-pagination-color: var(--brand-text);
      --bs-pagination-border-color: var(--brand-border);
      --bs-pagination-active-bg: var(--brand-primary);
      --bs-pagination-active-border-color: var(--brand-primary);
      font-size: 13px;
    }
    .pagination .page-link { border-radius: 8px; margin: 0 2px; }

    /* Mobile */
    .mobile-toggle {
      display: none;
      background: var(--brand-bg);
      border: none;
      width: 40px; height: 40px;
      border-radius: 10px;
      font-size: 18px;
      color: var(--brand-text);
    }
    .sidebar-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.4);
      z-index: 99;
    }

    @media (max-width: 991.98px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.show { transform: translateX(0); }
      .main-wrapper { margin-left: 0; }
      .mobile-toggle { display: flex; align-items: center; justify-content: center; }
      .topbar { padding: 14px 20px; }
      .content-area { padding: 20px; }
      .sidebar-backdrop.show { display: block; }
    }
  </style>
  @stack('styles')
</head>
<body>
<div class="app-wrapper">

  <!-- ===== Sidebar ===== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo">U</div>
      <div class="brand-text">
        <strong>SPK Bidikmisi</strong>
        <small>Universitas Tanjungpura</small>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">Menu Utama</div>
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
      </a>
      <a href="{{ route('alternatif.index') }}" class="{{ request()->routeIs('alternatif.*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Data Alternatif
      </a>

      <div class="nav-label">Konfigurasi</div>
      <a href="{{ route('kriteria.index') }}" class="{{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
        <i class="bi bi-sliders2"></i> Kriteria
      </a>
      <a href="{{ route('subkriteria.index') }}" class="{{ request()->routeIs('subkriteria.*') ? 'active' : '' }}">
        <i class="bi bi-list-check"></i> Sub-Kriteria
      </a>

      <div class="nav-label">Perhitungan</div>
      <a href="{{ route('ahp.index') }}" class="{{ request()->routeIs('ahp.*') ? 'active' : '' }}">
        <i class="bi bi-calculator-fill"></i> AHP (Bobot)
      </a>
      <a href="{{ route('saw.index') }}" class="{{ request()->routeIs('saw.*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line-fill"></i> Perhitungan SAW
      </a>
      <a href="{{ route('topsis.index') }}" class="{{ request()->routeIs('topsis.*') ? 'active' : '' }}">
        <i class="bi bi-graph-up-arrow"></i> Perhitungan TOPSIS
      </a>

      <div class="nav-label">Hasil</div>
      <a href="{{ route('hasil.index') }}" class="{{ request()->routeIs('hasil.index') ? 'active' : '' }}">
        <i class="bi bi-trophy-fill"></i> Hasil Akhir
      </a>
      <a href="{{ route('hasil.bandingkan') }}" class="{{ request()->routeIs('hasil.bandingkan') ? 'active' : '' }}">
        <i class="bi bi-shuffle"></i> Bandingkan Metode
      </a>
    </nav>

    <div class="sidebar-footer">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
      </form>
    </div>
  </aside>

  <div class="sidebar-backdrop" id="backdrop"></div>

  <!-- ===== Main ===== -->
  <div class="main-wrapper">
    <header class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="mobile-toggle" id="mobileToggle"><i class="bi bi-list"></i></button>
        <div>
          <h1 class="page-title">@yield('title', 'Dashboard')</h1>
          <p class="page-subtitle">Sistem Pendukung Keputusan Penerimaan Bidikmisi</p>
        </div>
      </div>
      <div class="topbar-user">
        <div class="user-info d-none d-sm-block">
          <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
          <small>Administrator</small>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
      </div>
    </header>

    <main class="content-area">
      @if(session('ok'))
        <div class="alert alert-success d-flex align-items-center gap-2 mb-3">
          <i class="bi bi-check-circle-fill"></i> {{ session('ok') }}
        </div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger mb-3">
          <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <ul class="mb-0 ps-0" style="list-style:none;">
              @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toggle = document.getElementById('mobileToggle');
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('backdrop');

  toggle?.addEventListener('click', () => {
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
  });
  backdrop?.addEventListener('click', () => {
    sidebar.classList.remove('show');
    backdrop.classList.remove('show');
  });
</script>
@stack('scripts')
</body>
</html>