<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — UnissVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#0a0a0a;--bg-2:#111;--border:#2a2a2a;--text:#f5f5f5;--text-muted:#777;--text-dim:#444;--accent:#a78bfa;--red:#f87171; }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { background:var(--bg);color:var(--text);font-family:'Sora',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px; }
        .auth-container { width:100%;max-width:480px; }
        .auth-logo { text-align:center;margin-bottom:32px; }
        .auth-logo-icon { width:56px;height:56px;background:linear-gradient(135deg,#a78bfa,#7c3aed);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:10px; }
        .auth-logo h1 { font-family:'Space Mono',monospace;font-size:24px;font-weight:700; }
        .auth-logo p { font-size:13px;color:var(--text-muted);margin-top:4px; }
        .auth-card { background:var(--bg-2);border:1px solid var(--border);border-radius:16px;padding:28px; }
        .form-row { display:grid;grid-template-columns:1fr 1fr;gap:12px; }
        .form-group { margin-bottom:14px; }
        .form-label { display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:5px;text-transform:uppercase;letter-spacing:0.5px; }
        .form-input { width:100%;padding:11px 13px;background:#0a0a0a;border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:'Sora',sans-serif;font-size:14px;transition:border-color 0.15s;outline:none; }
        .form-input:focus { border-color:var(--accent); }
        .form-input::placeholder { color:var(--text-dim); }
        .form-error { font-size:12px;color:var(--red);margin-top:3px; }
        .form-hint { font-size:11px;color:var(--text-dim);margin-top:3px; }
        .btn-primary { width:100%;padding:12px;background:var(--text);color:var(--bg);border:none;border-radius:10px;font-family:'Sora',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:opacity 0.15s;margin-top:6px; }
        .btn-primary:hover { opacity:0.85; }
        .auth-footer { text-align:center;margin-top:20px;font-size:14px;color:var(--text-muted); }
        .auth-footer a { color:var(--accent); }
        .section-divider { font-size:11px;font-weight:700;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;margin:18px 0 12px; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <div class="auth-logo-icon">🌐</div>
            <h1>UnissVerse</h1>
            <p>Bergabung dengan komunitas kampus</p>
        </div>

        <div class="auth-card">
            <h2 style="font-size:18px;font-weight:700;margin-bottom:18px">Buat akun baru</h2>

            @if($errors->any())
                <div style="background:rgba(248,113,113,0.1);border:1px solid rgba(248,113,113,0.3);border-radius:8px;padding:10px 14px;margin-bottom:14px;font-size:13px;color:#f87171">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Budi Santoso" required autofocus>
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-input" placeholder="budisantoso" required>
                        @error('username') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Kampus</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="budi@mahasiswa.univ.ac.id" required>
                    <p class="form-hint">Gunakan email kampus untuk verifikasi otomatis</p>
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="section-divider">Info Akademik (opsional)</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" class="form-input" placeholder="20230001">
                        @error('nim') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Angkatan</label>
                        <input type="number" name="year" value="{{ old('year') }}" class="form-input" placeholder="{{ date('Y') }}" min="1990" max="{{ date('Y') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Fakultas</label>
                        <input type="text" name="faculty" value="{{ old('faculty') }}" class="form-input" placeholder="Teknik">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jurusan / Prodi</label>
                        <input type="text" name="major" value="{{ old('major') }}" class="form-input" placeholder="Informatika">
                    </div>
                </div>

                <div class="section-divider">Password</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-input" placeholder="Min 8 karakter" required>
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Daftar Sekarang 🚀</button>
            </form>
        </div>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</body>
</html>
