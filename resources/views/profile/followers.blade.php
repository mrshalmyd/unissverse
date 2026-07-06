@extends('layouts.app')

@section('title', 'Followers @' . $user->username)

@section('content')
    <div class="feed-header">
        <div style="display:flex;align-items:center;gap:16px;padding:12px 0">
            <button onclick="history.back()" style="background:none;border:none;color:var(--text);padding:6px;border-radius:50%;cursor:pointer">
                <i data-lucide="arrow-left" size="20"></i>
            </button>
            <div>
                <div style="font-size:17px;font-weight:700">{{ $user->name }}</div>
                <div style="font-size:12px;color:var(--text-muted)">@{{ $user->username }}</div>
            </div>
        </div>
        <div class="feed-tabs">
            <a href="{{ route('profile.followers', $user->username) }}" class="feed-tab active">Followers</a>
            <a href="{{ route('profile.following', $user->username) }}" class="feed-tab">Following</a>
        </div>
    </div>

    @forelse($followers as $follower)
        <div style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid var(--border)">
            <a href="{{ route('profile.show', $follower->username) }}">
                <img src="{{ $follower->avatar_url }}" alt="{{ $follower->name }}"
                     style="width:48px;height:48px;border-radius:50%;object-fit:cover">
            </a>
            <div style="flex:1;min-width:0">
                <a href="{{ route('profile.show', $follower->username) }}" style="display:flex;align-items:center;gap:6px">
                    <span style="font-weight:700;font-size:15px">{{ $follower->name }}</span>
                    @if($follower->is_verified)
                        <span class="verified-badge"><i data-lucide="check" size="10" color="white"></i></span>
                    @endif
                </a>
                <div style="font-size:13px;color:var(--text-muted)">@{{ $follower->username }}</div>
                @if($follower->bio)
                    <div style="font-size:13px;color:var(--text-muted);margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $follower->bio }}</div>
                @endif
            </div>
            @auth
                @if(auth()->id() !== $follower->id)
                    <button class="btn-follow {{ auth()->user()->isFollowing($follower) ? 'following' : '' }}"
                            data-username="{{ $follower->username }}"
                            onclick="toggleFollowBtn(this)">
                        {{ auth()->user()->isFollowing($follower) ? 'Following' : 'Follow' }}
                    </button>
                @endif
            @endauth
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">👥</div>
            <h3>Belum ada followers</h3>
        </div>
    @endforelse

    @if($followers->hasPages())
        <div style="padding:16px;text-align:center">{{ $followers->links() }}</div>
    @endif
@endsection

@push('scripts')
<script>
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
