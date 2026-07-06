@extends('layouts.app')

@section('title', $query ? 'Hasil pencarian: ' . $query : 'Explore')

@section('content')
    <!-- HEADER -->
    <div class="feed-header">
        <div style="padding:12px 0">
            <form action="{{ route('search') }}" method="GET" id="searchForm">
                <div style="position:relative">
                    <i data-lucide="search" size="18" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted)"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $query }}"
                        placeholder="Cari postingan, orang, atau #tagar..."
                        autofocus
                        autocomplete="off"
                        style="width:100%;padding:10px 14px 10px 40px;background:var(--bg-3);border:1px solid var(--border);border-radius:20px;color:var(--text);font-family:'Sora',sans-serif;font-size:14px;outline:none;transition:border-color 0.15s"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--border)'"
                        id="searchInput"
                    >
                    @if($query)
                    <a href="{{ route('search') }}" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-muted)">
                        <i data-lucide="x" size="16"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>

        @if($query || $tag)
        <div class="feed-tabs" style="margin-top:0">
            <a href="{{ route('search', ['q' => $query, 'tab' => 'posts']) }}"
               class="feed-tab {{ ($tab === 'posts' || $tab === 'all') ? 'active' : '' }}">Post</a>
            <a href="{{ route('search', ['q' => $query, 'tab' => 'users']) }}"
               class="feed-tab {{ $tab === 'users' ? 'active' : '' }}">Orang</a>
            <a href="{{ route('search', ['q' => $query, 'tab' => 'hashtags']) }}"
               class="feed-tab {{ $tab === 'hashtags' ? 'active' : '' }}">Tagar</a>
        </div>
        @endif
    </div>

    @if($tag)
        <!-- HASHTAG PAGE -->
        <div style="padding:16px;border-bottom:1px solid var(--border)">
            <div style="font-size:28px;font-weight:800;color:var(--accent)">#{{ $tag }}</div>
            @php $tagModel = \App\Models\Hashtag::where('name', $tag)->first(); @endphp
            @if($tagModel)
                <div style="font-size:13px;color:var(--text-muted);margin-top:4px">
                    {{ number_format($tagModel->posts_count) }} postingan
                </div>
            @endif
        </div>
        @if($posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->count())
            @foreach($posts as $post)
                <x-post-card :post="$post" />
            @endforeach
            <div style="padding:16px;text-align:center">{{ $posts->links() }}</div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">🔍</div>
                <h3>Belum ada post dengan #{{ $tag }}</h3>
            </div>
        @endif

    @elseif($query)
        <!-- SEARCH RESULTS -->
        @if($tab === 'posts' || $tab === 'all')
            @if($posts->count())
                @foreach($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
                @if($posts->hasPages())
                    <div style="padding:16px;text-align:center">{{ $posts->links() }}</div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h3>Tidak ada post ditemukan</h3>
                    <p>Coba kata kunci lain</p>
                </div>
            @endif
        @endif

        @if($tab === 'users')
            @if($users->count())
                <div style="padding:8px 0">
                    @foreach($users as $user)
                        <a href="{{ route('profile.show', $user->username) }}"
                           style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid var(--border);transition:background 0.1s"
                           onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                           onmouseout="this.style.background=''">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                 style="width:48px;height:48px;border-radius:50%;object-fit:cover;flex-shrink:0">
                            <div style="flex:1;min-width:0">
                                <div style="display:flex;align-items:center;gap:6px">
                                    <span style="font-weight:700;font-size:15px">{{ $user->name }}</span>
                                    @if($user->is_verified)
                                        <span class="verified-badge"><i data-lucide="check" size="10" color="white"></i></span>
                                    @endif
                                </div>
                                <div style="font-size:13px;color:var(--text-muted)">@{{ $user->username }}</div>
                                @if($user->bio)
                                    <div style="font-size:13px;color:var(--text-muted);margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                                        {{ $user->bio }}
                                    </div>
                                @endif
                            </div>
                            @auth
                                @if(auth()->id() !== $user->id)
                                    <button class="btn-follow {{ auth()->user()->isFollowing($user) ? 'following' : '' }}"
                                            data-username="{{ $user->username }}"
                                            onclick="event.preventDefault(); toggleFollowBtn(this)"
                                            style="flex-shrink:0">
                                        {{ auth()->user()->isFollowing($user) ? 'Following' : 'Follow' }}
                                    </button>
                                @endif
                            @endauth
                        </a>
                    @endforeach
                </div>
                @if($users->hasPages())
                    <div style="padding:16px;text-align:center">{{ $users->links() }}</div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">👤</div>
                    <h3>Tidak ada pengguna ditemukan</h3>
                </div>
            @endif
        @endif

        @if($tab === 'hashtags')
            @if($hashtags->count())
                @foreach($hashtags as $tag)
                    <a href="{{ route('search', ['tag' => $tag->name]) }}"
                       style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid var(--border);transition:background 0.1s"
                       onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                       onmouseout="this.style.background=''">
                        <div style="width:44px;height:44px;background:var(--accent-dim);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">#</div>
                        <div>
                            <div style="font-weight:700;color:var(--accent)">#{{ $tag->name }}</div>
                            <div style="font-size:13px;color:var(--text-muted)">{{ number_format($tag->posts_count) }} post</div>
                        </div>
                    </a>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">#</div>
                    <h3>Tidak ada tagar ditemukan</h3>
                </div>
            @endif
        @endif

    @else
        <!-- EXPLORE - No query: show trending -->
        <div style="padding:16px;border-bottom:1px solid var(--border)">
            <div style="font-size:18px;font-weight:700;margin-bottom:14px">🔥 Trending di Kampus</div>
            @foreach($trending ?? [] as $trend)
                <a href="{{ route('search', ['tag' => $trend->name]) }}"
                   style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
                    <div>
                        <div style="font-weight:700;color:var(--accent);font-size:15px">#{{ $trend->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">{{ number_format($trend->posts_count) }} postingan</div>
                    </div>
                    <i data-lucide="trending-up" size="16" style="color:var(--text-muted)"></i>
                </a>
            @endforeach
        </div>
    @endif
@endsection

@section('right-sidebar')
    <div class="widget">
        <div class="widget-title">💡 Tips Pencarian</div>
        <ul style="font-size:13px;color:var(--text-muted);line-height:2;list-style:none">
            <li>🔍 Ketik nama orang atau topik</li>
            <li>#️⃣ Cari <strong style="color:var(--accent)">#tagar</strong> populer</li>
            <li>👤 Temukan teman sekampus</li>
            <li>📚 Filter berdasarkan tab</li>
        </ul>
    </div>
@endsection

@push('scripts')
<script>
    // Live search on typing (debounced)
    let timeout;
    document.getElementById('searchInput')?.addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            if (this.value.length > 1 || this.value.length === 0) {
                document.getElementById('searchForm').submit();
            }
        }, 500);
    });

    async function toggleFollowBtn(btn) {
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
</script>
@endpush
