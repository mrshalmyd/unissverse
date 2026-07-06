@extends('layouts.app')

@section('title', $user->name . ' (@' . $user->username . ')')

@section('content')
    <!-- BACK + HEADER -->
    <div class="feed-header">
        <div style="display:flex;align-items:center;gap:16px;padding:12px 0">
            <button onclick="history.back()" style="background:none;border:none;color:var(--text);padding:6px;border-radius:50%;cursor:pointer">
                <i data-lucide="arrow-left" size="20"></i>
            </button>
            <div>
                <div style="font-size:17px;font-weight:700">{{ $user->name }}</div>
                <div style="font-size:12px;color:var(--text-muted)">{{ $user->posts_count }} post</div>
            </div>
        </div>
    </div>

    <!-- PROFILE CARD -->
    <div style="padding:20px 16px;border-bottom:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                 style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--border)">

            <div style="display:flex;gap:8px;align-items:center">
                @if($isOwnProfile)
                    <a href="{{ route('profile.edit') }}"
                       style="padding:8px 20px;border-radius:20px;border:1px solid var(--border-light);font-size:14px;font-weight:600;color:var(--text)">
                        Edit Profil
                    </a>
                @else
                    @auth
                    <button class="btn-follow {{ $isFollowing ? 'following' : '' }}"
                            id="followBtn" data-username="{{ $user->username }}"
                            onclick="toggleFollow(this)">
                        {{ $isFollowing ? 'Following' : 'Follow' }}
                    </button>
                    @else
                    <a href="{{ route('login') }}"
                       style="padding:8px 20px;border-radius:20px;background:var(--text);color:var(--bg);font-size:14px;font-weight:600">
                        Follow
                    </a>
                    @endauth
                @endif
            </div>
        </div>

        <div style="margin-bottom:10px">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:2px">
                <h1 style="font-size:20px;font-weight:700">{{ $user->name }}</h1>
                @if($user->is_verified)
                    <span class="verified-badge"><i data-lucide="check" size="11" color="white"></i></span>
                @endif
            </div>
            <div style="font-size:14px;color:var(--text-muted)">@{{ $user->username }}</div>
        </div>

        @if($user->bio)
            <p style="font-size:15px;line-height:1.6;margin-bottom:10px">{{ $user->bio }}</p>
        @endif

        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:14px;font-size:13px;color:var(--text-muted)">
            @if($user->faculty || $user->major)
                <span>
                    <i data-lucide="graduation-cap" size="14" style="vertical-align:middle;margin-right:4px"></i>
                    {{ $user->major }}@if($user->faculty) · {{ $user->faculty }}@endif
                </span>
            @endif
            @if($user->year)
                <span>
                    <i data-lucide="calendar" size="14" style="vertical-align:middle;margin-right:4px"></i>
                    Angkatan {{ $user->year }}
                </span>
            @endif
            @if($user->website)
                <a href="{{ $user->website }}" target="_blank" style="color:var(--accent)">
                    <i data-lucide="link" size="14" style="vertical-align:middle;margin-right:4px"></i>
                    {{ parse_url($user->website, PHP_URL_HOST) }}
                </a>
            @endif
            <span>
                <i data-lucide="calendar-days" size="14" style="vertical-align:middle;margin-right:4px"></i>
                Bergabung {{ $user->created_at->format('M Y') }}
            </span>
        </div>

        <!-- Role badge -->
        <div style="margin-bottom:14px">
            <span style="display:inline-flex;align-items:center;gap:5px;background:var(--accent-dim);border:1px solid var(--accent);border-radius:20px;padding:3px 12px;font-size:12px;color:var(--accent);font-weight:600">
                @switch($user->role)
                    @case('lecturer') 🎓 Dosen @break
                    @case('staff') 🏢 Staff @break
                    @case('admin') ⚡ Admin @break
                    @default 🎒 Mahasiswa
                @endswitch
            </span>
        </div>

        <!-- Stats -->
        <div style="display:flex;gap:24px;font-size:14px">
            <a href="{{ route('profile.following', $user->username) }}" style="color:var(--text)">
                <strong>{{ number_format($user->following_count) }}</strong>
                <span style="color:var(--text-muted)"> Following</span>
            </a>
            <a href="{{ route('profile.followers', $user->username) }}" style="color:var(--text)">
                <strong>{{ number_format($user->followers_count) }}</strong>
                <span style="color:var(--text-muted)"> Followers</span>
            </a>
        </div>
    </div>

    <!-- POSTS TAB -->
    <div class="feed-header" style="position:relative">
        <div class="feed-tabs">
            <div class="feed-tab active">Post</div>
            <div class="feed-tab" style="color:var(--text-muted)">Balasan</div>
            <div class="feed-tab" style="color:var(--text-muted)">Disimpan</div>
        </div>
    </div>

    <!-- POSTS LIST -->
    @forelse($posts as $post)
        <x-post-card :post="$post" />
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <h3>Belum ada post</h3>
            <p>{{ $isOwnProfile ? 'Mulai berbagi sesuatu!' : $user->name . ' belum punya post.' }}</p>
        </div>
    @endforelse

    @if($posts->hasPages())
        <div style="padding:16px;text-align:center">{{ $posts->links() }}</div>
    @endif
@endsection

@push('scripts')
<script>
    async function toggleFollow(btn) {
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
