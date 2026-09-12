<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Service Notice') &bull; Rent-Bro</title>
  <meta name="robots" content="noindex, nofollow">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --gold: #F4C430;
      --gold-dark: #d4a017;
      --gold-glow: rgba(244, 196, 48, 0.25);
      --bg-dark: #050505;
      --card-bg: rgba(13, 18, 30, 0.85);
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
        radial-gradient(circle at 15% 20%, rgba(244, 196, 48, 0.07) 0%, transparent 40%),
        radial-gradient(circle at 85% 80%, rgba(26, 60, 105, 0.18) 0%, transparent 45%),
        radial-gradient(circle at 50% 50%, rgba(5, 5, 5, 0.96) 0%, #030304 100%);
      color: #ffffff;
      font-family: var(--font-sans);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      overflow-x: hidden;
    }

    .error-container {
      width: 100%;
      max-width: 640px;
      background: var(--card-bg);
      border: 1px solid var(--border-light);
      border-top: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 24px;
      backdrop-filter: blur(24px);
      padding: 48px 40px;
      text-align: center;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6), 0 0 40px rgba(244, 196, 48, 0.05);
    }

    .brand-row {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      text-decoration: none;
    }

    .brand-logo-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #000;
      box-shadow: 0 4px 15px var(--gold-glow);
    }

    .brand-title {
      font-family: var(--font-serif);
      font-size: 22px;
      font-weight: 700;
      letter-spacing: 0.05em;
      color: #ffffff;
    }

    .brand-title span {
      color: var(--gold);
    }

    .status-code {
      font-family: var(--font-serif);
      font-size: 88px;
      line-height: 1;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 0.02em;
      margin-bottom: 12px;
      text-shadow: 0 0 30px rgba(244, 196, 48, 0.3);
    }

    .error-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 9999px;
      background: rgba(244, 196, 48, 0.1);
      border: 1px solid rgba(244, 196, 48, 0.25);
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 20px;
    }

    .error-headline {
      font-family: var(--font-serif);
      font-size: 28px;
      font-weight: 600;
      line-height: 1.3;
      margin-bottom: 14px;
      color: #ffffff;
    }

    .error-description {
      font-size: 14.5px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 34px;
      max-width: 480px;
      margin-left: auto;
      margin-right: auto;
    }

    .actions-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 13px 24px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
      color: #000000;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.2s ease;
      box-shadow: 0 4px 16px var(--gold-glow);
      border: none;
      cursor: pointer;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 22px rgba(244, 196, 48, 0.4);
    }

    .btn-secondary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 13px 22px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.15);
      color: #ffffff;
      font-size: 13.5px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.2s ease;
      cursor: pointer;
    }

    .btn-secondary:hover {
      background: rgba(255, 255, 255, 0.12);
      border-color: rgba(255, 255, 255, 0.25);
    }

    .footer-support {
      margin-top: 36px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.45);
    }

    .footer-support a {
      color: var(--gold);
      text-decoration: none;
      transition: color 0.2s;
    }

    .footer-support a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="error-container">
    <!-- Brand Title -->
    <a href="{{ url('/') }}" class="brand-row">
      <div class="brand-logo-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width: 22px; height: 22px;">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-linecap="round" stroke-linejoin="round"/>
          <polyline points="9 22 9 12 15 12 15 22" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="brand-title">RENT<span>-BRO</span></div>
    </a>

    <!-- Status Code -->
    <div class="status-code">@yield('code', '500')</div>

    <!-- Category Badge -->
    <div class="error-badge">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;">
        <circle cx="12" cy="12" r="10"/>
        <line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <span>@yield('badge', 'Notice')</span>
    </div>

    <!-- Main Message Headline -->
    <h1 class="error-headline">@yield('headline', 'Service Notice')</h1>

    <!-- Subtitle / Safe Description -->
    <p class="error-description">
      @yield('description', 'We encountered an issue processing your request. Please try again or return to safety.')
    </p>

    <!-- Action Buttons -->
    <div class="actions-row">
      <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
          <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Return to Previous Page</span>
      </a>

      <a href="{{ url('/') }}" class="btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
          <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        <span>Homepage</span>
      </a>

      @auth('admin')
      <a href="{{ route('admin.dashboard') }}" class="btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
          <rect x="3" y="3" width="7" height="7"/>
          <rect x="14" y="3" width="7" height="7"/>
          <rect x="14" y="14" width="7" height="7"/>
          <rect x="3" y="14" width="7" height="7"/>
        </svg>
        <span>Admin Console</span>
      </a>
      @endauth
    </div>

    <!-- Footer Support Link -->
    <div class="footer-support">
      Need assistance? Contact <a href="{{ route('contact') }}">RentBro Executive Concierge</a> for support.
    </div>
  </div>

</body>
</html>
