<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account — Levitas Gaming</title>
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

    <div class="auth-card" id="signup-card" role="main" aria-labelledby="signup-heading">

      <div class="auth-card-header">
        <h1 class="auth-title" id="signup-heading">Join Levitas Gaming</h1>
        <p class="auth-sub">Create your account and start building.</p>
      </div>

      @if($errors->any())
        <div class="auth-alert auth-alert--error" role="alert" id="signup-error">
          ⚠️ {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}" id="signup-form" autocomplete="off">
        @csrf

        {{-- Username --}}
        <div class="form-group" id="group-username">
          <label class="form-label" for="username">Username</label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">🎮</span>
            <input type="text" id="username" name="username" class="form-input"
                   placeholder="e.g. titan_player" maxlength="40"
                   pattern="[A-Za-z0-9_\-]{3,40}" autocomplete="username" required
                   value="{{ old('username') }}" />
          </div>
          <span class="form-hint">3–40 chars. Letters, numbers, _ or - only.</span>
        </div>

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
          <label class="form-label" for="password">Password</label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">🔒</span>
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="Min 8 chars, 1 uppercase, 1 number"
                   autocomplete="new-password" minlength="8" required />
            <button type="button" class="toggle-pw" id="toggle-pw-1" aria-label="Toggle password visibility">👁</button>
          </div>
          <div class="strength-bar" id="strength-bar" aria-hidden="true">
            <div class="strength-fill" id="strength-fill"></div>
          </div>
          <span class="strength-label" id="strength-label"></span>
        </div>

        {{-- Confirm Password --}}
        <div class="form-group" id="group-confirm">
          <label class="form-label" for="password_confirmation">Confirm Password</label>
          <div class="input-wrap">
            <span class="input-icon" aria-hidden="true">🔑</span>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                   placeholder="Re-enter password" autocomplete="new-password" required />
            <button type="button" class="toggle-pw" id="toggle-pw-2" aria-label="Toggle confirm password visibility">👁</button>
          </div>
          <span class="form-hint match-hint" id="match-hint"></span>
        </div>

        {{-- Terms --}}
        <label class="checkbox-row" for="terms">
          <input type="checkbox" id="terms" name="terms" required />
          <span class="checkbox-custom"></span>
          I agree to the <a href="#" id="link-terms">Terms of Service</a>
        </label>

        <button type="submit" class="btn-auth" id="btn-signup">
          <span>Create Account</span>
          <span class="btn-arrow">→</span>
        </button>
      </form>

      <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}" id="link-to-login">Sign in</a>
      </p>

    </div>
  </main>

  <script>
    function bindToggle(btnId, inputId) {
      document.getElementById(btnId).addEventListener('click', function () {
        const pw = document.getElementById(inputId);
        const show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        this.textContent = show ? '🙈' : '👁';
      });
    }
    bindToggle('toggle-pw-1', 'password');
    bindToggle('toggle-pw-2', 'password_confirmation');

    const pw     = document.getElementById('password');
    const fill   = document.getElementById('strength-fill');
    const label  = document.getElementById('strength-label');
    const levels = [
      { pct: 20,  color: '#ff4444', text: 'Too weak' },
      { pct: 40,  color: '#ff8c42', text: 'Weak' },
      { pct: 65,  color: '#f5d800', text: 'Fair' },
      { pct: 85,  color: '#00c896', text: 'Strong' },
      { pct: 100, color: '#00f5ff', text: 'Very strong 🚀' },
    ];
    function score(val) {
      let s = 0;
      if (val.length >= 8)             s++;
      if (val.length >= 12)            s++;
      if (/[A-Z]/.test(val))           s++;
      if (/[0-9]/.test(val))           s++;
      if (/[^A-Za-z0-9]/.test(val))   s++;
      return s;
    }
    pw.addEventListener('input', function () {
      const s   = score(this.value);
      const lvl = levels[Math.max(0, s - 1)] ?? levels[0];
      fill.style.width      = this.value ? lvl.pct + '%' : '0%';
      fill.style.background = lvl.color;
      label.textContent     = this.value ? lvl.text : '';
      label.style.color     = lvl.color;
    });

    const confirmPw = document.getElementById('password_confirmation');
    const hint      = document.getElementById('match-hint');
    function checkMatch() {
      if (!confirmPw.value) { hint.textContent = ''; return; }
      const match = pw.value === confirmPw.value;
      hint.textContent = match ? '✅ Passwords match' : '❌ Passwords do not match';
      hint.style.color = match ? '#00c896' : '#ff6b6b';
    }
    confirmPw.addEventListener('input', checkMatch);
    pw.addEventListener('input', checkMatch);

    document.getElementById('signup-form').addEventListener('submit', function (e) {
      if (pw.value !== confirmPw.value) {
        e.preventDefault();
        hint.textContent = '❌ Passwords do not match';
        hint.style.color = '#ff6b6b';
        confirmPw.focus();
      }
    });
  </script>
</body>
</html>

