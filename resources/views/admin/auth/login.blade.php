<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Executive Access &bull; Administrator Portal &mdash; Rent-Bro</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    :root {
      --gold: #F4C430;
      --gold-dark: #d4a017;
      --gold-glow: rgba(244, 196, 48, 0.35);
      --bg-dark: #050505;
      --card-bg: rgba(13, 18, 30, 0.7);
      --border-light: rgba(255, 255, 255, 0.12);
      --font-serif: 'Cormorant Garamond', Georgia, serif;
      --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: var(--bg-dark);
      background-image: 
        radial-gradient(circle at 15% 20%, rgba(244, 196, 48, 0.08) 0%, transparent 40%),
        radial-gradient(circle at 85% 80%, rgba(26, 60, 105, 0.15) 0%, transparent 45%),
        radial-gradient(circle at 50% 50%, rgba(5, 5, 5, 0.95) 0%, #030304 100%);
      color: #ffffff;
      font-family: var(--font-sans);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 30px 20px;
      overflow-x: hidden;
    }

    .login-container {
      width: 100%;
      max-width: 1080px;
      background: var(--card-bg);
      border: 1px solid var(--border-light);
      border-top: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 28px;
      backdrop-filter: blur(28px);
      -webkit-backdrop-filter: blur(28px);
      box-shadow: 
        0 30px 70px rgba(0, 0, 0, 0.8),
        0 0 40px rgba(0, 0, 0, 0.5);
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      overflow: hidden;
      position: relative;
    }

    /* Left Brand & Details Panel */
    .brand-panel {
      padding: 55px 48px;
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.01) 100%), rgba(8, 12, 22, 0.6);
      border-right: 1px solid var(--border-light);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
    }

    .brand-panel::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 150px;
      background: linear-gradient(to top, rgba(244, 196, 48, 0.04), transparent);
      pointer-events: none;
    }

    .brand-logo-row {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 30px;
    }

    .brand-logo-icon {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: linear-gradient(135deg, rgba(244, 196, 48, 0.2) 0%, rgba(244, 196, 48, 0.05) 100%);
      border: 1px solid var(--gold);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold);
      box-shadow: 0 0 20px var(--gold-glow);
    }

    .brand-logo-title {
      font-size: 26px;
      font-weight: 800;
      letter-spacing: -0.5px;
      color: #ffffff;
    }

    .brand-logo-title span {
      color: var(--gold);
    }

    .portal-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(244, 196, 48, 0.1);
      border: 1px solid rgba(244, 196, 48, 0.3);
      padding: 6px 14px;
      border-radius: 50px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 22px;
    }

    .brand-headline {
      font-family: var(--font-serif);
      font-size: 38px;
      font-weight: 600;
      line-height: 1.2;
      color: #ffffff;
      margin-bottom: 16px;
    }

    .brand-headline span {
      color: var(--gold);
    }

    .brand-desc {
      font-size: 14.5px;
      line-height: 1.75;
      color: rgba(255, 255, 255, 0.75);
      margin-bottom: 35px;
    }

    .feature-list {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-bottom: 35px;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
    }

    .feature-icon-box {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.12);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold);
      flex-shrink: 0;
    }

    .feature-text h4 {
      font-size: 14px;
      font-weight: 600;
      color: #ffffff;
      margin-bottom: 2px;
    }

    .feature-text p {
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.6);
      line-height: 1.5;
    }

    .system-meta-badge {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 18px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 12px;
      font-size: 12px;
      color: rgba(255, 255, 255, 0.65);
    }

    .status-indicator-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #22c55e;
      box-shadow: 0 0 10px #22c55e;
    }

    /* Right Auth Form Panel */
    .form-panel {
      padding: 55px 44px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }

    .form-header {
      margin-bottom: 30px;
    }

    .form-header h2 {
      font-family: var(--font-serif);
      font-size: 32px;
      color: #ffffff;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .form-header p {
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.65);
      line-height: 1.6;
    }

    .alert-error {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: #fca5a5;
      padding: 14px 18px;
      border-radius: 12px;
      font-size: 13px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-group {
      margin-bottom: 22px;
    }

    .form-label {
      display: block;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.75);
      margin-bottom: 8px;
    }

    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 16px;
      color: rgba(255, 255, 255, 0.4);
      width: 18px;
      height: 18px;
      pointer-events: none;
      transition: color 0.25s ease;
    }

    .form-input {
      width: 100%;
      padding: 14px 16px 14px 48px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 14px;
      color: #ffffff;
      font-family: var(--font-sans);
      font-size: 14px;
      outline: none;
      transition: all 0.25s ease;
    }

    .form-input:focus {
      background: rgba(255, 255, 255, 0.08);
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(244, 196, 48, 0.18);
    }

    .form-input:focus + .input-icon,
    .input-wrapper:focus-within .input-icon {
      color: var(--gold);
    }

    .checkbox-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 26px;
      font-size: 13px;
    }

    .remember-wrap {
      display: flex;
      align-items: center;
      gap: 8px;
      color: rgba(255, 255, 255, 0.7);
      cursor: pointer;
      user-select: none;
    }

    .remember-wrap input[type="checkbox"] {
      accent-color: var(--gold);
      width: 16px;
      height: 16px;
      cursor: pointer;
    }

    .btn-submit {
      width: 100%;
      padding: 15px 24px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
      color: #050505;
      font-family: var(--font-sans);
      font-size: 14.5px;
      font-weight: 700;
      letter-spacing: 0.04em;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 6px 25px rgba(244, 196, 48, 0.35);
      transition: all 0.25s ease;
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(244, 196, 48, 0.55);
      background: linear-gradient(135deg, #ffd700 0%, #e5a700 100%);
    }

    .btn-submit:active {
      transform: translateY(0);
    }

    /* Helper Credentials Card */
    .credentials-hint {
      margin-top: 26px;
      padding: 16px 20px;
      background: rgba(244, 196, 48, 0.06);
      border: 1px dashed rgba(244, 196, 48, 0.3);
      border-radius: 14px;
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.8);
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .credentials-hint-header {
      font-weight: 700;
      color: var(--gold);
      font-size: 11.5px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .credentials-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-family: monospace;
      font-size: 12px;
      background: rgba(0, 0, 0, 0.3);
      padding: 6px 10px;
      border-radius: 6px;
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .credentials-row span.label {
      color: rgba(255, 255, 255, 0.5);
    }

    .credentials-row span.val {
      color: #ffffff;
      font-weight: 600;
    }

    .footer-nav {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .footer-link {
      color: rgba(255, 255, 255, 0.55);
      text-decoration: none;
      font-size: 13px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: color 0.2s ease;
    }

    .footer-link:hover {
      color: var(--gold);
    }

    @media (max-width: 900px) {
      .login-container {
        grid-template-columns: 1fr;
        max-width: 520px;
      }
      .brand-panel {
        border-right: none;
        border-bottom: 1px solid var(--border-light);
        padding: 40px 30px;
      }
      .form-panel {
        padding: 40px 30px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    
    <!-- Left Details & Governance Panel -->
    <div class="brand-panel">
      <div>
        <!-- Brand Logo Row -->
        <div class="brand-logo-row">
          <div class="brand-logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 26px; height: 26px;">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-linecap="round" stroke-linejoin="round"/>
              <polyline points="9 22 9 12 15 12 15 22" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="brand-logo-title">
            RENT<span>-BRO</span>
          </div>
        </div>

        <div class="portal-badge">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
          <span>Executive Administration Console</span>
        </div>

        <h1 class="brand-headline">
          Unified Property &amp; <span>Tenancy Governance</span>
        </h1>

        <p class="brand-desc">
          The centralized administrative backplane for managing verified luxury residences, corporate office leases, escrow ledgers, and resident service dispatches with institutional precision.
        </p>

        <!-- Feature Capabilities -->
        <div class="feature-list">
          <div class="feature-item">
            <div class="feature-icon-box">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
              </svg>
            </div>
            <div class="feature-text">
              <h4>Real Estate &amp; Unit Portfolio Control</h4>
              <p>CRUD operations, occupancy tracking, price matrices, and digital unit configurations.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon-box">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
              </svg>
            </div>
            <div class="feature-text">
              <h4>Digital Leases &amp; Financial Ledgers</h4>
              <p>Automated tenancy contracts, security deposit escrow, and live transaction auditing.</p>
            </div>
          </div>

          <div class="feature-item">
            <div class="feature-icon-box">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
            </div>
            <div class="feature-text">
              <h4>Zero-Trust Isolation &amp; Audit Logs</h4>
              <p>Dedicated administrative guard separation isolated from the public marketplace.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Live Node Badge -->
      <div class="system-meta-badge">
        <span class="status-indicator-dot"></span>
        <span>Secure Administrative Node Active &bull; SSL/TLS Encrypted</span>
      </div>
    </div>

    <!-- Right Authentication Form Panel -->
    <div class="form-panel">
      <div class="form-header">
        <h2>Administrator Sign In</h2>
        <p>Authenticate with your enterprise credentials to manage the platform.</p>
      </div>

      <!-- Error Notification -->
      @if($errors->any())
        <div class="alert-error">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; flex-shrink: 0;">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      @if(session('success'))
        <div style="background: rgba(34, 197, 94, 0.12); border: 1px solid rgba(34, 197, 94, 0.3); color: #86efac; padding: 14px 18px; border-radius: 12px; font-size: 13px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px; flex-shrink: 0;">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <!-- Login Form -->
      <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <!-- Email Field -->
        <div class="form-group">
          <label class="form-label" for="email">Admin Email Address</label>
          <div class="input-wrapper">
            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            <input 
              type="email" 
              name="email" 
              id="email" 
              class="form-input" 
              value="{{ old('email', app()->environment('local') ? config('admin.email', 'admin@rentbro.com') : '') }}" 
              required 
              autofocus 
              placeholder="{{ app()->environment('local') ? config('admin.email', 'admin@rentbro.com') : 'admin@domain.com' }}"
              autocomplete="email"
            >
          </div>
        </div>

        <!-- Password Field -->
        <div class="form-group">
          <label class="form-label" for="password">Master Password</label>
          <div class="input-wrapper">
            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <input 
              type="password" 
              name="password" 
              id="password" 
              class="form-input" 
              required 
              placeholder="••••••••"
              autocomplete="current-password"
            >
          </div>
        </div>

        <!-- Remember Me Checkbox -->
        <div class="checkbox-row">
          <label class="remember-wrap" for="remember">
            <input type="checkbox" name="remember" id="remember" checked>
            <span>Remember active session</span>
          </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-submit">
          <span>Authorize &amp; Access Dashboard</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 17px; height: 17px;">
            <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </form>

      <!-- Default Credentials Helper Card (Local Environment Only) -->
      @if (app()->environment('local'))
      <div class="credentials-hint">
        <div class="credentials-hint-header">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Development Default Credentials</span>
        </div>
        <div class="credentials-row">
          <span class="label">Email:</span>
          <span class="val">{{ config('admin.email', 'admin@rentbro.com') }}</span>
        </div>
        <div class="credentials-row">
          <span class="label">Password:</span>
          <span class="val">{{ config('admin.password', 'password') }}</span>
        </div>
      </div>
      @endif

      <!-- Return to Public Site -->
      <div class="footer-nav">
        <a href="{{ route('home') }}" class="footer-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 15px; height: 15px;">
            <circle cx="12" cy="12" r="10"/>
            <line x1="2" y1="12" x2="22" y2="12"/>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
          </svg>
          <span>Return to Rent-Bro Public Website</span>
        </a>
      </div>

    </div>

  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) {
        lucide.createIcons();
      }
    });
  </script>
</body>
</html>
