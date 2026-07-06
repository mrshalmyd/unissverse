<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UnissVerse') — Forum Universitas</title>
    <meta name="description" content="UnissVerse — Forum diskusi mahasiswa universitas">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Heroicons / Lucide via CDN -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        :root {
            --bg: #0a0a0a;
            --bg-2: #111111;
            --bg-3: #1a1a1a;
            --bg-hover: #1f1f1f;
            --border: #2a2a2a;
            --border-light: #333;
            --text: #f5f5f5;
            --text-muted: #777;
            --text-dim: #555;
            --accent: #a78bfa;
            --accent-hover: #c4b5fd;
            --accent-dim: #1e1535;
            --green: #34d399;
            --red: #f87171;
            --yellow: #fbbf24;
            --sidebar-w: 240px;
            --feed-w: 620px;
            --right-w: 320px;
            --radius: 12px;
            --radius-sm: 8px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            line-height: 1.5;
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }
        button { cursor: pointer; font-family: inherit; }

        /* ===========================
           LAYOUT
        =========================== */
        .app-layout {
            display: flex;
            min-height: 100vh;
            max-width: 1280px;
            margin: 0 auto;
        }

        /* ===========================
           SIDEBAR
        =========================== */
        .sidebar {
            width: var(--sidebar-w);
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 16px 12px;
            border-right: 1px solid var(--border);
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 12px 24px;
            font-family: 'Space Mono', monospace;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--accent), #7c3aed);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            color: var(--text-muted);
            font-weight: 500;
            font-size: 15px;
            transition: all 0.15s;
            position: relative;
        }

        .nav-item:hover, .nav-item.active {
            background: var(--bg-hover);
            color: var(--text);
        }

        .nav-item.active { color: var(--text); font-weight: 600; }

        .nav-item i { flex-shrink: 0; }

        .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: background 0.15s;
        }

        .sidebar-user:hover { background: var(--bg-hover); }

        .sidebar-user img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        .sidebar-user-info { flex: 1; overflow: hidden; }
        .sidebar-user-name { font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-handle { font-size: 12px; color: var(--text-muted); }

        /* ===========================
           MAIN FEED
        =========================== */
        .main-content {
            flex: 1;
            max-width: var(--feed-w);
            border-right: 1px solid var(--border);
        }

        .feed-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 16px;
        }

        .feed-tabs {
            display: flex;
        }

        .feed-tab {
            flex: 1;
            text-align: center;
            padding: 16px;
            font-size: 15px;
            font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.15s;
        }

        .feed-tab:hover { color: var(--text); }
        .feed-tab.active { color: var(--text); border-bottom-color: var(--text); font-weight: 600; }

        /* ===========================
           COMPOSE BOX
        =========================== */
        .compose-box {
            display: flex;
            gap: 12px;
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        .compose-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .compose-form { flex: 1; }

        .compose-textarea {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            resize: none;
            min-height: 48px;
            line-height: 1.5;
        }

        .compose-textarea::placeholder { color: var(--text-dim); }

        .compose-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .compose-tools { display: flex; gap: 4px; }

        .compose-tool-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            padding: 6px;
            border-radius: 6px;
            transition: all 0.15s;
        }

        .compose-tool-btn:hover { background: var(--bg-hover); color: var(--accent); }

        .compose-char-count {
            font-size: 12px;
            color: var(--text-muted);
        }

        .compose-char-count.warning { color: var(--yellow); }
        .compose-char-count.danger { color: var(--red); }

        .btn-post {
            background: var(--text);
            color: var(--bg);
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Sora', sans-serif;
            transition: opacity 0.15s;
        }

        .btn-post:hover { opacity: 0.85; }
        .btn-post:disabled { opacity: 0.3; cursor: not-allowed; }

        /* ===========================
           POST CARD
        =========================== */
        .post-card {
            display: flex;
            gap: 12px;
            padding: 16px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: background 0.1s;
            position: relative;
        }

        .post-card:hover { background: rgba(255,255,255,0.02); }

        .post-avatar-wrap { flex-shrink: 0; display: flex; flex-direction: column; align-items: center; }

        .post-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .post-thread-line {
            width: 2px;
            background: var(--border);
            flex: 1;
            margin-top: 6px;
            min-height: 20px;
            border-radius: 1px;
        }

        .post-body { flex: 1; min-width: 0; }

        .post-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .post-username {
            font-weight: 600;
            font-size: 14px;
        }

        .post-username:hover { text-decoration: underline; }

        .verified-badge {
            width: 16px;
            height: 16px;
            background: var(--accent);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .post-handle {
            font-size: 13px;
            color: var(--text-muted);
        }

        .post-time {
            font-size: 12px;
            color: var(--text-muted);
            margin-left: auto;
        }

        .post-more-btn {
            background: none;
            border: none;
            color: var(--text-muted);
            padding: 4px;
            border-radius: 6px;
            opacity: 0;
            transition: opacity 0.15s;
        }

        .post-card:hover .post-more-btn { opacity: 1; }

        .post-content {
            font-size: 15px;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-word;
            margin-bottom: 10px;
        }

        .post-content .hashtag { color: var(--accent); }
        .post-content .mention { color: var(--accent); }

        .post-media {
            display: grid;
            gap: 4px;
            margin-bottom: 10px;
            border-radius: var(--radius-sm);
            overflow: hidden;
        }

        .post-media.one img { width: 100%; max-height: 400px; object-fit: cover; }
        .post-media.two { grid-template-columns: 1fr 1fr; }
        .post-media.two img { width: 100%; height: 200px; object-fit: cover; }

        .post-category-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--bg-3);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .post-actions {
            display: flex;
            gap: 0;
            margin-left: -8px;
        }

        .post-action-btn {
            display: flex;
            align-items: center;
            gap: 5px;
            background: none;
            border: none;
            color: var(--text-muted);
            padding: 6px 8px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-family: 'Sora', sans-serif;
            transition: all 0.15s;
        }

        .post-action-btn:hover { color: var(--text); }
        .post-action-btn.liked { color: var(--red); }
        .post-action-btn.reposted { color: var(--green); }
        .post-action-btn.bookmarked { color: var(--accent); }

        .post-action-btn:hover .like-icon { color: var(--red); }
        .post-action-btn:hover .repost-icon { color: var(--green); }

        /* ===========================
           RIGHT SIDEBAR
        =========================== */
        .right-sidebar {
            width: var(--right-w);
            padding: 16px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .widget {
            background: var(--bg-2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px;
            margin-bottom: 16px;
        }

        .widget-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .trend-item {
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
        }

        .trend-item:last-child { border-bottom: none; }
        .trend-item:hover .trend-tag { color: var(--accent-hover); }

        .trend-tag {
            font-weight: 600;
            font-size: 14px;
            color: var(--accent);
        }

        .trend-count {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .suggest-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
        }

        .suggest-user img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .suggest-user-info { flex: 1; }
        .suggest-user-name { font-size: 14px; font-weight: 600; }
        .suggest-user-handle { font-size: 12px; color: var(--text-muted); }

        .btn-follow {
            background: transparent;
            border: 1px solid var(--border-light);
            color: var(--text);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Sora', sans-serif;
            transition: all 0.15s;
        }

        .btn-follow:hover { background: var(--text); color: var(--bg); border-color: var(--text); }
        .btn-follow.following { background: transparent; border-color: var(--border-light); color: var(--text-muted); }

        /* ===========================
           MISC COMPONENTS
        =========================== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state-icon { font-size: 48px; margin-bottom: 16px; opacity: 0.5; }
        .empty-state h3 { font-size: 20px; font-weight: 600; color: var(--text); margin-bottom: 8px; }

        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            margin-bottom: 16px;
        }

        .alert-success { background: rgba(52, 211, 153, 0.1); border: 1px solid rgba(52, 211, 153, 0.3); color: var(--green); }
        .alert-error { background: rgba(248, 113, 113, 0.1); border: 1px solid rgba(248, 113, 113, 0.3); color: var(--red); }

        /* Loading */
        .spinner {
            width: 20px; height: 20px;
            border: 2px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===========================
           RESPONSIVE
        =========================== */
        @media (max-width: 1100px) {
            .right-sidebar { display: none; }
            .main-content { max-width: none; border-right: none; }
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .mobile-nav {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0; right: 0;
                background: var(--bg);
                border-top: 1px solid var(--border);
                padding: 8px 0;
                z-index: 200;
            }
            .mobile-nav-item {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 3px;
                color: var(--text-muted);
                font-size: 10px;
                padding: 6px;
            }
            .mobile-nav-item.active { color: var(--text); }
            body { padding-bottom: 70px; }
        }

        @media (min-width: 769px) {
            .mobile-nav { display: none; }
        }

        /* Fade in animation */
        .post-card { animation: fadeIn 0.2s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    @stack('styles')
</head>
<body>

<div class="app-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-icon">🌐</div>
            UnissVerse
        </a>

        <nav>
            <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <i data-lucide="home" size="20"></i>
                Beranda
            </a>

            @auth
            <a href="{{ route('feed') }}" class="nav-item {{ request()->routeIs('feed') ? 'active' : '' }}">
                <i data-lucide="users" size="20"></i>
                Following
            </a>
            @endauth

            <a href="{{ route('explore') }}" class="nav-item {{ request()->routeIs('explore') ? 'active' : '' }}">
                <i data-lucide="search" size="20"></i>
                Explore
            </a>

            @auth
            <a href="{{ route('notifications') }}" class="nav-item {{ request()->routeIs('notifications') ? 'active' : '' }}">
                <i data-lucide="bell" size="20"></i>
                Notifikasi
                <span class="notif-badge nav-badge" style="display:none"></span>
            </a>

            <a href="{{ route('bookmarks') }}" class="nav-item {{ request()->routeIs('bookmarks') ? 'active' : '' }}">
                <i data-lucide="bookmark" size="20"></i>
                Disimpan
            </a>

            <a href="{{ route('profile.show', auth()->user()->username) }}" class="nav-item">
                <i data-lucide="user" size="20"></i>
                Profil
            </a>
            @endauth
        </nav>

        <div class="sidebar-bottom">
            @auth
                <form action="{{ route('logout') }}" method="POST" style="margin-bottom:8px">
                    @csrf
                    <button type="submit" class="nav-item" style="width:100%;border:none;background:none;text-align:left;">
                        <i data-lucide="log-out" size="20"></i>
                        Keluar
                    </button>
                </form>
                <a href="{{ route('profile.show', auth()->user()->username) }}" class="sidebar-user">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                        <div class="sidebar-user-handle">@{{ auth()->user()->username }}</div>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-item">
                    <i data-lucide="log-in" size="20"></i>
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="nav-item">
                    <i data-lucide="user-plus" size="20"></i>
                    Daftar
                </a>
            @endauth
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success" style="margin:16px;border-radius:8px">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- RIGHT SIDEBAR -->
    <aside class="right-sidebar">
        @yield('right-sidebar')
    </aside>
</div>

<!-- MOBILE NAV -->
<nav class="mobile-nav">
    <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <i data-lucide="home" size="22"></i>
        Beranda
    </a>
    <a href="{{ route('explore') }}" class="mobile-nav-item">
        <i data-lucide="search" size="22"></i>
        Explore
    </a>
    @auth
    <a href="{{ route('feed') }}" class="mobile-nav-item">
        <i data-lucide="users" size="22"></i>
        Following
    </a>
    <a href="{{ route('profile.show', auth()->user()->username) }}" class="mobile-nav-item">
        <i data-lucide="user" size="22"></i>
        Profil
    </a>
    @endauth
</nav>

<script>
    // Init Lucide icons
    lucide.createIcons();

    // CSRF setup for fetch
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // Post actions (like, repost, bookmark)
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-action]');
        if (!btn) return;

        const action = btn.dataset.action;
        const postId = btn.dataset.postId;
        if (!action || !postId) return;

        e.preventDefault();
        e.stopPropagation();

        try {
            const res = await fetch(`/posts/${postId}/${action}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            });

            if (res.status === 401) {
                window.location.href = '/login';
                return;
            }

            const data = await res.json();
            const countEl = btn.querySelector('.count');

            if (action === 'like') {
                btn.classList.toggle('liked', data.status === 'liked');
                if (countEl) countEl.textContent = data.likes_count;
            } else if (action === 'repost') {
                btn.classList.toggle('reposted', data.status === 'reposted');
                if (countEl) countEl.textContent = data.reposts_count;
            } else if (action === 'bookmark') {
                btn.classList.toggle('bookmarked', data.status === 'saved');
            }
        } catch (err) {
            console.error(err);
        }
    });

    // Char counter for compose
    const textarea = document.querySelector('.compose-textarea');
    const charCount = document.querySelector('.compose-char-count');
    const postBtn = document.querySelector('.btn-post');

    if (textarea) {
        textarea.addEventListener('input', () => {
            const len = textarea.value.length;
            const remaining = 500 - len;
            if (charCount) {
                charCount.textContent = remaining;
                charCount.className = 'compose-char-count' +
                    (remaining < 20 ? ' danger' : remaining < 80 ? ' warning' : '');
            }
            if (postBtn) postBtn.disabled = len === 0 || len > 500;

            // Auto-resize
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        });
    }

    // Navigate to post on card click (not action buttons)
    document.addEventListener('click', (e) => {
        const card = e.target.closest('.post-card[data-post-id]');
        if (!card) return;
        if (e.target.closest('a, button, [data-action]')) return;
        window.location.href = `/post/${card.dataset.postId}`;
    });
</script>

@stack('scripts')
</body>
</html>
