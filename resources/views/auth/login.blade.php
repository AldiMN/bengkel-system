<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – BengkelPro</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f5f6fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── WRAPPER ────────────────────────── */
        .login-wrapper {
            display: flex;
            width: 900px;
            min-height: 540px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.12);
        }

        /* ── LEFT PANEL (MERAH) ─────────────── */
        .login-left {
            width: 42%;
            background: #C0392B;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 36px;
            position: relative;
            overflow: hidden;
        }
        /* Decorative circles */
        .login-left::before {
            content: '';
            position: absolute; top: -70px; right: -70px;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }
        .login-left::after {
            content: '';
            position: absolute; bottom: -50px; left: -50px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(0,0,0,.10);
        }
        .login-left-inner { position: relative; z-index: 1; text-align: center; }

        .logo-circle {
            width: 80px; height: 80px;
            background: rgba(255,255,255,.15);
            border: 2px solid rgba(255,255,255,.3);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
        }
        .logo-circle svg { width: 40px; height: 40px; fill: white; }

        .login-left h1 {
            color: white; font-size: 24px; font-weight: 700;
            letter-spacing: -.5px; margin-bottom: 8px;
        }
        .login-left p {
            color: rgba(255,255,255,.8); font-size: 13px;
            line-height: 1.6; max-width: 200px; margin: 0 auto;
        }

        .feature-tags { margin-top: 32px; display: flex; flex-direction: column; gap: 8px; }
        .feature-tag {
            display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            padding: 8px 14px;
            color: white; font-size: 12px; font-weight: 500;
        }
        .feature-tag i { font-size: 13px; opacity: .85; }

        /* ── RIGHT PANEL (PUTIH) ────────────── */
        .login-right {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 44px;
        }
        .login-form-box { width: 100%; max-width: 340px; }

        .login-form-box h2 { font-size: 22px; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }
        .login-form-box .sub { font-size: 13px; color: #6c757d; margin-bottom: 28px; }

        /* Role selector */
        .role-tabs { display: flex; gap: 8px; margin-bottom: 22px; }
        .role-tab {
            flex: 1; padding: 10px 8px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px; font-weight: 500;
            cursor: pointer; background: white;
            color: #6c757d; text-align: center;
            transition: all .15s; line-height: 1.3;
        }
        .role-tab i { display: block; font-size: 18px; margin-bottom: 4px; }
        .role-tab.active {
            border-color: #C0392B;
            background: #fdf2f2;
            color: #C0392B;
            font-weight: 600;
        }

        /* Form */
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; font-size: 12px; font-weight: 600;
            color: #1a1a1a; margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: .3px;
        }
        .input-wrap { position: relative; }
        .input-wrap i {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%);
            color: #bdc3c7; font-size: 14px;
        }
        .form-control {
            width: 100%; padding: 10px 12px 10px 36px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px; font-size: 14px;
            font-family: inherit; color: #1a1a1a;
            background: white; outline: none; transition: border .2s;
        }
        .form-control:focus { border-color: #C0392B; }
        .form-control.is-invalid { border-color: #E74C3C; background: #fdf2f2; }

        .toggle-pw {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            color: #bdc3c7; cursor: pointer; background: none; border: none;
            font-size: 14px;
        }

        /* Remember + forgot */
        .form-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
        .remember-label { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #6c757d; cursor: pointer; }
        .remember-label input[type="checkbox"] { accent-color: #C0392B; }
        .forgot-link { font-size: 12px; color: #C0392B; cursor: pointer; font-weight: 500; }
        .forgot-link:hover { text-decoration: underline; }

        /* Submit button */
        .btn-login {
            width: 100%; padding: 12px;
            background: #C0392B; color: white;
            border: none; border-radius: 8px;
            font-size: 14px; font-weight: 700;
            font-family: inherit; cursor: pointer;
            transition: background .2s; letter-spacing: .3px;
        }
        .btn-login:hover { background: #922B21; }
        .btn-login:active { transform: scale(.99); }

        /* Error */
        .error-msg {
            background: #fdf2f2; border: 1px solid #f5c6c6;
            color: #C0392B; font-size: 12px;
            padding: 10px 14px; border-radius: 8px;
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }

        /* Footer */
        .login-footer { text-align: center; margin-top: 20px; font-size: 11px; color: #bdc3c7; }

        @media (max-width: 680px) {
            .login-wrapper { flex-direction: column; width: 95%; min-height: auto; }
            .login-left { width: 100%; padding: 36px 24px; }
            .feature-tags { flex-direction: row; flex-wrap: wrap; justify-content: center; }
            .login-right { padding: 32px 24px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    <!-- ── LEFT PANEL ── -->
    <div class="login-left">
        <div class="login-left-inner">
            <div class="logo-circle">
                <svg viewBox="0 0 24 24">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                </svg>
            </div>
            <h1>MR_011</h1>

            <div class="feature-tags">
                <div class="feature-tag">
                    <i class="fa-solid fa-calendar-check"></i>
                    Jadwal Servis Digital
                </div>
                <div class="feature-tag">
                    <i class="fa-solid fa-file-invoice"></i>
                    Invoice Otomatis PDF
                </div>
                <div class="feature-tag">
                    <i class="fa-solid fa-chart-pie"></i>
                    Laporan Keuangan
                </div>
            </div>
        </div>
    </div>

    <!-- ── RIGHT PANEL ── -->
    <div class="login-right">
        <div class="login-form-box">
            <h2>Selamat Datang 👋</h2>
            <p class="sub">Masuk ke panel manajemen bengkel Anda</p>

            {{-- Error Message --}}
            @if($errors->has('login'))
            <div class="error-msg">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ $errors->first('login') }}
            </div>
            @endif

            {{-- Role Selector --}}
            <div class="role-tabs">
                <div class="role-tab active" id="tab-admin" onclick="selectRole('admin')">
                    <i class="fa-solid fa-user-shield"></i>
                    Admin / Owner
                </div>
                <div class="role-tab" id="tab-mekanik" onclick="selectRole('mekanik')">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    Mekanik
                </div>
            </div>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <input type="hidden" name="role" id="role-input" value="admin">

                {{-- Username --}}
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            autofocus
                            required
                        >
                    </div>
                    @error('username')
                    <small style="color:#C0392B;font-size:11px;">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-pw" onclick="togglePassword()">
                            <i class="fa-regular fa-eye" id="pw-icon"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                    <a class="forgot-link" href="#">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket" style="margin-right:6px;"></i>
                    Masuk Sekarang
                </button>
            </form>

            <div class="login-footer">
                <p>&copy; {{ date('Y') }} BengkelPro &mdash; Tugas Akhir Skripsi</p>
            </div>
        </div>
    </div>

</div>

<script>
function selectRole(role) {
    document.getElementById('role-input').value = role;
    document.getElementById('tab-admin').classList.toggle('active', role === 'admin');
    document.getElementById('tab-mekanik').classList.toggle('active', role === 'mekanik');
}

function togglePassword() {
    const pw   = document.getElementById('password');
    const icon = document.getElementById('pw-icon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.className = 'fa-regular fa-eye-slash';
    } else {
        pw.type = 'password';
        icon.className = 'fa-regular fa-eye';
    }
}
</script>
</body>
</html>
