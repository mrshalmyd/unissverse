@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- FEED HEADER TABS -->
    <div class="feed-header">
        <div class="feed-tabs">
            <a href="{{ route('home') }}" class="feed-tab active">Semua</a>
            @auth
            <a href="{{ route('feed') }}" class="feed-tab">Following</a>
            @endauth
        </div>
    </div>

    <!-- COMPOSE BOX -->
    @auth
    <div class="compose-box">
        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="compose-avatar">
        <div class="compose-form">
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" id="composeForm">
                @csrf
                <textarea
                    name="content"
                    class="compose-textarea"
                    placeholder="Ada apa di kampus hari ini?"
                    maxlength="500"
                    rows="2"
                ></textarea>

                @if($errors->has('content'))
                    <p style="color:var(--red);font-size:12px;margin-top:4px">{{ $errors->first('content') }}</p>
                @endif

                <div class="compose-actions">
                    <div class="compose-tools">
                        <label class="compose-tool-btn" title="Tambah gambar">
                            <i data-lucide="image" size="18"></i>
                            <input type="file" name="media[]" multiple accept="image/*" style="display:none" id="mediaInput">
                        </label>
                        <button type="button" class="compose-tool-btn" title="Pilih kategori" onclick="toggleCategoryPicker()">
                            <i data-lucide="tag" size="18"></i>
                        </button>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px">
                        <span class="compose-char-count">500</span>
                        <button type="submit" class="btn-post" disabled>Post</button>
                    </div>
                </div>

                <!-- Category picker (hidden by default) -->
                <div id="categoryPicker" style="display:none;margin-top:10px;display:flex;gap:6px;flex-wrap:wrap">
                    @foreach($categories as $cat)
                        <label style="cursor:pointer">
                            <input type="radio" name="category_id" value="{{ $cat->id }}" style="display:none" class="cat-radio">
                            <span class="post-category-tag cat-option" style="cursor:pointer" data-id="{{ $cat->id }}">
                                <span style="color:{{ $cat->color }}">●</span>
                                {{ $cat->name }}
                            </span>
                        </label>
                    @endforeach
                </div>

                <!-- Media preview -->
                <div id="mediaPreview" style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px"></div>
            </form>
        </div>
    </div>
    @else
    <div style="padding:20px 16px;border-bottom:1px solid var(--border);text-align:center">
        <p style="color:var(--text-muted);margin-bottom:12px">Bergabung dengan komunitas kampus</p>
        <div style="display:flex;gap:8px;justify-content:center">
            <a href="{{ route('login') }}" style="padding:8px 20px;border-radius:20px;border:1px solid var(--border-light);font-size:14px;font-weight:600">Masuk</a>
            <a href="{{ route('register') }}" style="padding:8px 20px;border-radius:20px;background:var(--text);color:var(--bg);font-size:14px;font-weight:600">Daftar</a>
        </div>
    </div>
    @endauth

    <!-- POSTS FEED -->
    @forelse($posts as $post)
        <x-post-card :post="$post" :showThread="$post->replies_count > 0" />
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">💬</div>
            <h3>Belum ada postingan</h3>
            <p>Jadilah yang pertama berbagi!</p>
        </div>
    @endforelse

    <!-- PAGINATION -->
    @if($posts->hasPages())
        <div style="padding:16px;text-align:center">
            {{ $posts->links() }}
        </div>
    @endif
@endsection

@section('right-sidebar')
    <!-- TRENDING HASHTAGS -->
    @if($trending->count())
    <div class="widget">
        <div class="widget-title">🔥 Trending di Kampus</div>
        @foreach($trending as $tag)
            <div class="trend-item">
                <div class="trend-tag">#{{ $tag->name }}</div>
                <div class="trend-count">{{ number_format($tag->posts_count) }} post</div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- CATEGORIES -->
    @if($categories->count())
    <div class="widget">
        <div class="widget-title">📚 Kategori Forum</div>
        @foreach($categories as $cat)
            <div class="trend-item">
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="color:{{ $cat->color }};font-size:16px">●</span>
                    <div>
                        <div class="trend-tag" style="color:var(--text)">{{ $cat->name }}</div>
                        @if($cat->description)
                        <div class="trend-count">{{ $cat->description }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    <!-- SUGGESTED USERS -->
    @auth
    <div class="widget" id="suggestWidget">
        <div class="widget-title">👥 Siapa yang mungkin kamu kenal</div>
        <div id="suggestList">
            <!-- filled by JS -->
            @foreach(\App\Models\User::where('id', '!=', auth()->id())
                ->where('is_active', true)
                ->inRandomOrder()->take(4)->get() as $su)
                <div class="suggest-user">
                    <a href="{{ route('profile.show', $su->username) }}">
                        <img src="{{ $su->avatar_url }}" alt="{{ $su->name }}">
                    </a>
                    <div class="suggest-user-info">
                        <div class="suggest-user-name">
                            <a href="{{ route('profile.show', $su->username) }}">{{ $su->name }}</a>
                            @if($su->is_verified)
                                <span class="verified-badge" style="width:13px;height:13px;vertical-align:middle"><i data-lucide="check" size="8" color="white"></i></span>
                            @endif
                        </div>
                        <div class="suggest-user-handle">@{{ $su->username }}</div>
                    </div>
                    <button class="btn-follow {{ auth()->user()->isFollowing($su) ? 'following' : '' }}"
                            data-username="{{ $su->username }}"
                            onclick="toggleFollowWidget(this)">
                        {{ auth()->user()->isFollowing($su) ? 'Following' : 'Follow' }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>
    @endauth

    <div style="font-size:12px;color:var(--text-dim);padding:0 4px;line-height:1.8">
        <a href="#" style="color:var(--text-dim)">Tentang</a> ·
        <a href="#" style="color:var(--text-dim)">Kebijakan</a> ·
        <a href="#" style="color:var(--text-dim)">Bantuan</a>
        <br>© 2025 UnissVerse
    </div>
@endsection

@push('scripts')
<script>
    // Category picker toggle
    let catPickerVisible = false;
    function toggleCategoryPicker() {
        catPickerVisible = !catPickerVisible;
        const picker = document.getElementById('categoryPicker');
        if (picker) picker.style.display = catPickerVisible ? 'flex' : 'none';
    }

    // Follow buttons in sidebar widget
    async function toggleFollowWidget(btn) {
        const username = btn.dataset.username;
        const res = await fetch(`/@${username}/follow`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        if (res.ok) {
            const data = await res.json();
            const following = data.status === 'followed';
            btn.textContent = following ? 'Following' : 'Follow';
            btn.classList.toggle('following', following);
        }
    }

    // Category selection highlight
    document.querySelectorAll('.cat-option').forEach(opt => {
        opt.addEventListener('click', () => {
            document.querySelectorAll('.cat-option').forEach(o => o.style.background = '');
            opt.style.background = 'var(--accent-dim)';
            opt.style.borderColor = 'var(--accent)';
        });
    });

    // Media preview
    document.getElementById('mediaInput')?.addEventListener('change', (e) => {
        const preview = document.getElementById('mediaPreview');
        preview.innerHTML = '';
        [...e.target.files].forEach(file => {
            const reader = new FileReader();
            reader.onload = ev => {
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.style.cssText = 'width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--border)';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
