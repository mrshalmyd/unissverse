<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — UnissVerse</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0a; --bg-2: #111; --border: #2a2a2a;
            --text: #f5f5f5; --text-muted: #777; --text-dim: #444;
            --accent: #a78bfa; --accent-hover: #c4b5fd; --accent-dim: #1e1535;
            --red: #f87171;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: var(--bg); color: var(--text); font-family: 'Sora', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }

        .auth-container {
            width: 100%; max-width: 400px;
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .auth-logo-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            border-radius: 20px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 12px;
        }

        .auth-logo h1 {
            font-family: 'Space Mono', monospace;
            font-size: 28px; font-weight: 700;
            letter-spacing: -1px;
        }

        .auth-logo p {
            font-size: 14px; color: var(--text-muted); margin-top: 4px;
        }

        .auth-card {
            background: var(--bg-2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
        }

        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--text-muted); margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%; padding: 12px 14px;
            background: #0a0a0a; border: 1px solid var(--border);
            border-radius: 10px; color: var(--text);
            font-family: 'Sora', sans-serif; font-size: 15px;
            transition: border-color 0.15s;
            outline: none;
        }

        .form-input:focus { border-color: var(--accent); }
        .form-input::placeholder { color: var(--text-dim); }

        .form-error {
            font-size: 12px; color: var(--red); margin-top: 4px;
        }

        .form-check {
            display: flex; align-items: center; gap: 8px;
            font-size: 14px; color: var(--text-muted); cursor: pointer;
        }

        .btn-primary {
            width: 100%; padding: 13px;
            background: var(--text); color: var(--bg);
            border: none; border-radius: 10px;
            font-family: 'Sora', sans-serif;
            font-size: 15px; font-weight: 700;
            cursor: pointer; transition: opacity 0.15s;
            margin-top: 8px;
        }

        .btn-primary:hover { opacity: 0.85; }

        .auth-footer {
            text-align: center; margin-top: 24px;
            font-size: 14px; color: var(--text-muted);
        }

        .auth-footer a { color: var(--accent); }
        .auth-footer a:hover { color: var(--accent-hover); }

        .divider {
            text-align: center; position: relative;
            margin: 20px 0; font-size: 12px; color: var(--text-dim);
        }

        .divider::before, .divider::after {
            content: ''; position: absolute; top: 50%;
            width: calc(50% - 30px); height: 1px;
            background: var(--border);
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <div class="auth-logo-icon">🌐</div>
            <h1>UnissVerse</h1>
            <p>Forum diskusi civitas akademika</p>
        </div>

        <div class="auth-card">
            <h2 style="font-size:20px;font-weight:700;margin-bottom:20px">Masuk ke akun</h2>

            @if($errors->any())
                <div style="background:rgba(248,113,113,0.1);border:1px solid rgba(248,113,113,0.3);border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:14px;color:#f87171">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-input" placeholder="mahasiswa@univ.ac.id" required autofocus>
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <label class="form-check">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" style="font-size:13px;color:var(--accent)">Lupa password?</a>
                </div>

                <button type="submit" class="btn-primary">Masuk</button>
            </form>
        </div>

        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    </div>
</body>
</html>
