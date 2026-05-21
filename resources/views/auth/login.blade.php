<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign In — Levitas Gaming</title>
  <meta name="robots" content="noindex" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}" />
</head>
<body class="auth-body">

  <div class="auth-bg" aria-hidden="true">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="hero-grid"></div>
  </div>

  <main class="auth-wrap" id="main-content">

    <a href="{{ route('home') }}" class="nav-logo auth-logo" aria-label="Home">LEVITAS<span>GAMING</span></a>

    <div class="auth-card" id="login-card" role="main" aria-labelledby="login-heading">

      <div class="auth-card-header">
        <h1 class="auth-title" id="login-heading">Welcome Back</h1>
        <p class="auth-sub">Sign in to your account to continue.</p>
      </div>

      {{-- Error / flash messages --}}
      @if($errors->any())
        <div class="auth-alert auth-alert--error" role="alert" id="login-error">
          ⚠️ {{ $errors->first() }}
        </div>
      @endif

      @if(session('error'))
        <div class="auth-alert auth-alert--error" role="alert">
          ⚠️ {{ session('error') }}
        </div>
      @endif

      <form method="POST" action="{{ url('/login') }}" id="login-form" novalidate autocomplete="on">
        @csrf

        {{-- Email --}}
        <div class="form-group" id="group-email">
          <label class="form-label" for="email">Email Address</label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">✉️</span>
            <input type="email" id="email" name="email" class="form-input"
                   placeholder="you@example.com" autocomplete="email" required
                   value="{{ old('email') }}" />
          </div>
        </div>

        {{-- Password --}}
        <div class="form-group" id="group-password">
          <div class="label-row">
            <label class="form-label" for="password">Password</label>
            <a href="#" class="forgot-link" id="forgot-link">Forgot password?</a>
          </div>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">🔒</span>
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="••••••••" autocomplete="current-password" required />
            <button type="button" class="toggle-pw" id="toggle-pw-login" aria-label="Toggle password visibility">👁</button>
          </div>
        </div>

        {{-- Remember me --}}
        <label class="checkbox-row" for="remember">
          <input type="checkbox" id="remember" name="remember" />
          <span class="checkbox-custom"></span>
          Keep me signed in
        </label>

        <button type="submit" class="btn-auth" id="btn-login">
          <span>Sign In</span>
          <span class="btn-arrow">→</span>
        </button>
      </form>

      <p class="auth-switch">
        Don't have an account? <a href="{{ route('register') }}" id="link-to-signup">Create one free</a>
      </p>

    </div>
  </main>

  <script>
    document.getElementById('toggle-pw-login').addEventListener('click', function () {
      const pw = document.getElementById('password');
      const isText = pw.type === 'text';
      pw.type = isText ? 'password' : 'text';
      this.textContent = isText ? '👁' : '🙈';
    });
  </script>
</body>
</html>

