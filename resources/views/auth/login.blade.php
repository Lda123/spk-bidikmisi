<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — SPK Bidikmisi UNTAN</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    :root {
      --brand-primary: #4d6bff;
      --brand-green: #22c55e;
      --brand-yellow: #fbbf24;
      --brand-purple: #8b5cf6;
      --brand-pink: #ec4899;
      --brand-dark: #1a1d29;
      --brand-text: #2d3348;
      --brand-muted: #7c839a;
      --brand-border: #e8eaf1;
    }
    * { box-sizing: border-box; }
    body {
      font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
      margin: 0;
      min-height: 100vh;
      background: #fff;
      color: var(--brand-text);
    }

    .login-wrapper {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 100vh;
    }

    /* ===== Left: Hero ===== */
    .login-hero {
      position: relative;
      background: linear-gradient(135deg, #4d6bff 0%, #8b5cf6 50%, #ec4899 100%);
      padding: 56px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
      color: #fff;
    }
    .login-hero::before,
    .login-hero::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      opacity: .28;
    }
    .login-hero::before {
      width: 380px; height: 380px;
      background: #fbbf24;
      bottom: -140px; right: -120px;
    }
    .login-hero::after {
      width: 240px; height: 240px;
      background: #22c55e;
      top: 25%; left: -100px;
    }

    .hero-brand {
      display: flex;
      align-items: center;
      gap: 14px;
      position: relative;
      z-index: 2;
    }
    .hero-logo {
      width: 52px; height: 52px;
      border-radius: 16px;
      background: rgba(255,255,255,.22);
      backdrop-filter: blur(10px);
      border: 1.5px solid rgba(255,255,255,.35);
      display: flex; align-items: center; justify-content: center;
      font-weight: 800; font-size: 22px;
    }
    .hero-brand-text strong { display: block; font-size: 16px; font-weight: 800; }
    .hero-brand-text small { font-size: 12px; opacity: .85; }

    .hero-content { position: relative; z-index: 2; max-width: 520px; }
    .hero-content h1 {
      font-size: 52px;
      font-weight: 800;
      line-height: 1.05;
      letter-spacing: -0.02em;
      margin-bottom: 20px;
    }
    .hero-content h1 .highlight {
      background: linear-gradient(135deg, #fbbf24, #22c55e);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-content p {
      font-size: 16px;
      line-height: 1.6;
      opacity: .92;
      max-width: 460px;
    }

    .hero-badges { display: flex; gap: 12px; margin-top: 32px; flex-wrap: wrap; }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,.18);
      backdrop-filter: blur(10px);
      border: 1.5px solid rgba(255,255,255,.28);
      padding: 10px 16px;
      border-radius: 30px;
      font-size: 13px;
      font-weight: 600;
    }

    .hero-footer { position: relative; z-index: 2; font-size: 12.5px; opacity: .8; }

    /* ===== Right: Form ===== */
    .login-form-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 56px 40px;
      background: #fff;
    }
    .login-form-inner { width: 100%; max-width: 400px; }

    .form-eyebrow {
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .1em;
      color: var(--brand-primary);
      margin-bottom: 10px;
    }
    .login-form-inner h2 {
      font-size: 30px;
      font-weight: 800;
      color: var(--brand-dark);
      margin-bottom: 8px;
      letter-spacing: -0.02em;
    }
    .login-form-inner .subtitle {
      color: var(--brand-muted);
      font-size: 14px;
      margin-bottom: 32px;
    }

    .input-group-modern { margin-bottom: 18px; }
    .input-group-modern label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--brand-text);
      margin-bottom: 8px;
    }
    .input-with-icon { position: relative; }
    .input-with-icon i {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--brand-muted);
      font-size: 16px;
      pointer-events: none;
    }
    .input-with-icon input {
      width: 100%;
      padding: 13px 16px 13px 46px;
      border: 1.5px solid var(--brand-border);
      border-radius: 12px;
      font-size: 14px;
      font-family: inherit;
      color: var(--brand-text);
      transition: all .15s;
      background: #fafbfd;
    }
    .input-with-icon input:focus {
      outline: none;
      border-color: var(--brand-primary);
      background: #fff;
      box-shadow: 0 0 0 4px rgba(77, 107, 255, .12);
    }

    .btn-login {
      width: 100%;
      padding: 14px;
      background: var(--brand-dark);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-size: 14.5px;
      font-weight: 700;
      font-family: inherit;
      cursor: pointer;
      transition: all .15s;
      display: flex; align-items: center; justify-content: center; gap: 8px;
      margin-top: 8px;
    }
    .btn-login:hover {
      background: var(--brand-primary);
      transform: translateY(-1px);
      box-shadow: 0 10px 24px rgba(77, 107, 255, .3);
    }

    .alert-login {
      background: #fef2f2;
      border: 1.5px solid #fecaca;
      color: #b91c1c;
      padding: 12px 16px;
      border-radius: 12px;
      font-size: 13px;
      margin-bottom: 20px;
      display: flex; align-items: center; gap: 8px;
    }

    .form-hint {
      margin-top: 24px;
      padding: 14px 16px;
      background: #fafbfd;
      border: 1px dashed var(--brand-border);
      border-radius: 12px;
      font-size: 12.5px;
      color: var(--brand-muted);
      text-align: center;
    }
    .form-hint code {
      background: #fff;
      padding: 2px 6px;
      border-radius: 4px;
      color: var(--brand-primary);
      font-weight: 600;
    }

    @media (max-width: 991.98px) {
      .login-wrapper { grid-template-columns: 1fr; }
      .login-hero { display: none; }
      .login-form-panel { padding: 40px 24px; }
    }
    @media (max-width: 576px) {
      .login-form-inner h2 { font-size: 24px; }
    }
  </style>
</head>
<body>
<div class="login-wrapper">

  <!-- Left: Hero -->
  <div class="login-hero">
    <div class="hero-brand">
      <div class="hero-logo">U</div>
      <div class="hero-brand-text">
        <strong>SPK Bidikmisi</strong>
        <small>Universitas Tanjungpura</small>
      </div>
    </div>

    <div class="hero-content">
      <h1>Pilih penerima<br>beasiswa yang <span class="highlight">tepat</span>.</h1>
      <p>Sistem Pendukung Keputusan berbasis AHP, SAW, dan TOPSIS untuk membantu pengelola Bidikmisi UNTAN mengambil keputusan yang adil, terukur, dan dapat ditelusuri.</p>

      <div class="hero-badges">
        <div class="hero-badge"><i class="bi bi-shield-check"></i> AHP Konsisten</div>
        <div class="hero-badge"><i class="bi bi-bar-chart-line"></i> SAW &amp; TOPSIS</div>
        <div class="hero-badge"><i class="bi bi-file-earmark-text"></i> Laporan PDF</div>
      </div>
    </div>

    <div class="hero-footer">
      © {{ date('Y') }} Universitas Tanjungpura · Sistem Pendukung Keputusan
    </div>
  </div>

  <!-- Right: Form -->
  <div class="login-form-panel">
    <div class="login-form-inner">
      <div class="form-eyebrow">Selamat Datang</div>
      <h2>Masuk ke akun Anda</h2>
      <p class="subtitle">Kelola data alternatif, bobot AHP, dan hasil perangkingan.</p>

      @if($errors->any())
        <div class="alert-login">
          <i class="bi bi-exclamation-triangle-fill"></i>
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="input-group-modern">
          <label for="email">Email</label>
          <div class="input-with-icon">
            <i class="bi bi-envelope"></i>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="admin@spk.test" required autofocus>
          </div>
        </div>

        <div class="input-group-modern">
          <label for="password">Password</label>
          <div class="input-with-icon">
            <i class="bi bi-lock"></i>
            <input type="password" id="password" name="password"
                   placeholder="••••••••" required>
          </div>
        </div>

        <button type="submit" class="btn-login">
          Masuk <i class="bi bi-arrow-right"></i>
        </button>
      </form>

      <div class="form-hint">
        Default: <code>admin@spk.test</code> / <code>admin123</code>
      </div>
    </div>
  </div>
</div>
</body>
</html>