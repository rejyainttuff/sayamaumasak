<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun — Bali Culinary</title>
    <link rel="icon" type="image/png" href="{{ asset('Assets/images/baliculinarylogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/css/recipes.css') }}?v={{ filemtime(public_path('Assets/css/recipes.css')) }}">
</head>

<body class="recipe-page">
    <div class="auth-page">
        <img src="{{ asset('Assets/images/decor-hibiscus.png') }}" alt="" class="corner-hibiscus top-left" aria-hidden="true">
        <img src="{{ asset('Assets/images/decor-hibiscus.png') }}" alt="" class="corner-hibiscus bottom-right" aria-hidden="true">

        <div class="auth-top-brand">
            <a href="{{ route('home') }}" class="bali-brand brand-with-logo">
                <img src="{{ asset('Assets/images/baliculinarylogo.png') }}" alt="Bali Culinary" class="brand-logo-img auth-logo-img">
                <span>Bali <em style="font-style: normal; color: var(--terracotta);">Culinary</em></span>
            </a>
        </div>

        <div class="auth-split-shell">
            <div class="auth-intro">
                <h1>Nikmati kuliner Bali<br>dengan caramu sendiri.</h1>
                <p>Simpan resep favoritmu, bagikan racikan dapur keluarga, dan jelajahi kelezatan autentik dari seluruh penjuru Pulau Dewata.</p>
            </div>

            <div class="auth-card">
                <h2>Login Akun</h2>
                <p class="auth-card-sub">Masuk ke akunmu terlebih dahulu</p>

                @if (session('success'))
                    <div class="alert-banner success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-banner error">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="input-icon-wrap">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="m22 7-10 6L2 7" />
                        </svg>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autocomplete="email">
                    </div>

                    <div class="input-icon-wrap has-password-toggle">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input type="password" id="login-password" name="password" placeholder="Password" required autocomplete="current-password">
                        <button type="button" class="password-toggle-btn" id="toggle-login-password" aria-label="Tampilkan password" aria-pressed="false">
                            <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="icon-eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" style="display: none;">
                                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-6.5 0-10-7-10-7a21.8 21.8 0 0 1 5.06-5.94" />
                                <path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c6.5 0 10 7 10 7a21.8 21.8 0 0 1-3.17 4.26" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>

                    <div class="auth-row-between">
                        <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                            <input type="checkbox" name="remember" @checked(old('remember'))>
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.change') }}">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-terracotta rect" style="width: 100%; height: 42px;">Masuk</button>

                    <div class="auth-divider">atau</div>

                    <a href="{{ route('register') }}" class="btn-white" style="width: 100%; height: 42px;">Buat Akun</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const pwdInput = document.getElementById('login-password');
            const toggleBtn = document.getElementById('toggle-login-password');
            if (!pwdInput || !toggleBtn) {
                return;
            }
            const eyeOpen = toggleBtn.querySelector('.icon-eye-open');
            const eyeClosed = toggleBtn.querySelector('.icon-eye-closed');

            toggleBtn.addEventListener('click', function () {
                const show = pwdInput.type === 'password';
                pwdInput.type = show ? 'text' : 'password';
                toggleBtn.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.style.display = show ? 'none' : 'block';
                    eyeClosed.style.display = show ? 'block' : 'none';
                }
            });
        })();
    </script>
    <script src="{{ asset('Assets/js/animations.js') }}?v={{ filemtime(public_path('Assets/js/animations.js')) }}" defer></script>
</body>

</html>
