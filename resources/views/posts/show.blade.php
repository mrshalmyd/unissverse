@extends('layouts.app')

@section('title', $post->user->name . ' di UnissVerse')

@section('content')
    <!-- BACK HEADER -->
    <div class="feed-header">
        <div style="display:flex;align-items:center;gap:16px;padding:12px 0">
            <button onclick="history.back()" style="background:none;border:none;color:var(--text);padding:6px;border-radius:50%;cursor:pointer">
                <i data-lucide="arrow-left" size="20"></i>
            </button>
            <span style="font-size:17px;font-weight:700">Thread</span>
        </div>
    </div>

    <!-- PARENT POST (if reply) -->
    @if($post->parent)
        <x-post-card :post="$post->parent" :showThread="true" />
    @endif

    <!-- MAIN POST -->
    <article style="padding:16px;border-bottom:1px solid var(--border)">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
            <a href="{{ route('profile.show', $post->user->username) }}">
                <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                     style="width:44px;height:44px;border-radius:50%;object-fit:cover">
            </a>
            <div>
                <div style="display:flex;align-items:center;gap:6px">
                    <a href="{{ route('profile.show', $post->user->username) }}"
                       style="font-weight:700;font-size:15px">{{ $post->user->name }}</a>
                    @if($post->user->is_verified)
                        <span class="verified-badge"><i data-lucide="check" size="10" color="white"></i></span>
                    @endif
                </div>
                <div style="font-size:13px;color:var(--text-muted)">@{{ $post->user->username }}</div>
            </div>
            @auth
                @if(auth()->id() !== $post->user_id)
                    <button class="btn-follow" style="margin-left:auto"
                            id="followBtn" data-username="{{ $post->user->username }}"
                            onclick="toggleFollow(this)">
                        {{ auth()->user()->isFollowing($post->user) ? 'Following' : 'Follow' }}
                    </button>
                @endif
            @endauth
        </div>

        @if($post->category)
            <div class="post-category-tag" style="margin-bottom:10px">
                <span style="color:{{ $post->category->color }}">●</span>
                {{ $post->category->name }}
            </div>
        @endif

        <div style="font-size:17px;line-height:1.7;white-space:pre-wrap;word-break:break-word;margin-bottom:14px">
            {!! \Illuminate\Support\Str::of($post->content)
                ->replaceMatches('/#(\w+)/', '<a href="/explore?tag=$1" class="hashtag">#$1</a>')
                ->replaceMatches('/@(\w+)/', '<a href="/@$1" class="mention">@$1</a>') !!}
        </div>

        @if($post->media && count($post->media) > 0)
            <div class="post-media {{ count($post->media) === 1 ? 'one' : 'two' }}" style="margin-bottom:14px">
                @foreach($post->media as $img)
                    <img src="{{ asset('storage/' . $img) }}" alt="Post image">
                @endforeach
            </div>
        @endif

        <!-- Timestamp -->
        <div style="font-size:13px;color:var(--text-muted);padding:12px 0;border-bottom:1px solid var(--border);border-top:1px solid var(--border)">
            {{ $post->created_at->format('H:i · d M Y') }} ·
            <strong style="color:var(--text)">{{ number_format($post->views_count) }}</strong> tampilan
        </div>

        <!-- Stats -->
        @if($post->likes_count > 0 || $post->reposts_count > 0 || $post->replies_count > 0)
        <div style="display:flex;gap:20px;padding:12px 0;border-bottom:1px solid var(--border);font-size:14px">
            @if($post->replies_count > 0)
                <span><strong>{{ number_format($post->replies_count) }}</strong> <span style="color:var(--text-muted)">Balasan</span></span>
            @endif
            @if($post->reposts_count > 0)
                <span><strong>{{ number_format($post->reposts_count) }}</strong> <span style="color:var(--text-muted)">Repost</span></span>
            @endif
            @if($post->likes_count > 0)
                <span><strong>{{ number_format($post->likes_count) }}</strong> <span style="color:var(--text-muted)">Suka</span></span>
            @endif
        </div>
        @endif

        <!-- Actions -->
        <div class="post-actions" style="padding:4px 0;border-bottom:1px solid var(--border)">
            <button class="post-action-btn {{ $isLiked ? 'liked' : '' }}"
                    data-action="like" data-post-id="{{ $post->id }}" style="font-size:22px;padding:8px">
                <i data-lucide="heart" size="22" style="{{ $isLiked ? 'fill: var(--red); color: var(--red)' : '' }}"></i>
            </button>
            <button class="post-action-btn" style="font-size:22px;padding:8px" onclick="focusReply()">
                <i data-lucide="message-circle" size="22"></i>
            </button>
            <button class="post-action-btn {{ $isReposted ? 'reposted' : '' }}"
                    data-action="repost" data-post-id="{{ $post->id }}" style="font-size:22px;padding:8px">
                <i data-lucide="repeat-2" size="22" style="{{ $isReposted ? 'color: var(--green)' : '' }}"></i>
            </button>
            <button class="post-action-btn {{ $isBookmarked ? 'bookmarked' : '' }}"
                    data-action="bookmark" data-post-id="{{ $post->id }}" style="font-size:22px;padding:8px">
                <i data-lucide="bookmark" size="22" style="{{ $isBookmarked ? 'fill: var(--accent); color: var(--accent)' : '' }}"></i>
            </button>
        </div>
    </article>

    <!-- REPLY BOX -->
    @auth
    <div class="compose-box" id="replyBox">
        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="compose-avatar">
        <div class="compose-form">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $post->id }}">
                <textarea
                    name="content"
                    class="compose-textarea"
                    placeholder="Balas ke {{ $post->user->name }}..."
                    id="replyTextarea"
                    maxlength="500"
                    rows="2"
                ></textarea>
                <div class="compose-actions">
                    <span style="font-size:12px;color:var(--text-muted)">Membalas @{{ $post->user->username }}</span>
                    <div style="display:flex;align-items:center;gap:12px">
                        <span class="compose-char-count">500</span>
                        <button type="submit" class="btn-post" disabled>Balas</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @else
    <div style="padding:20px 16px;border-bottom:1px solid var(--border);text-align:center">
        <a href="{{ route('login') }}" style="color:var(--accent)">Masuk</a> untuk membalas
    </div>
    @endauth

    <!-- REPLIES -->
    <div id="replies">
        @forelse($post->replies as $reply)
            <x-post-card :post="$reply" />
        @empty
            <div class="empty-state" style="padding:40px 20px">
                <p style="color:var(--text-muted)">Belum ada balasan. Jadilah yang pertama!</p>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
<script>
    function focusReply() {
        const el = document.getElementById('replyTextarea');
        if (el) { el.focus(); el.scrollIntoView({ behavior: 'smooth' }); }
        else { window.location.href = '/login'; }
    }

    async function toggleFollow(btn) {
        const username = btn.dataset.username;
        const res = await fetch(`/@${username}/follow`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        if (res.ok) {
            const data = await res.json();
            btn.textContent = data.status === 'followed' ? 'Following' : 'Follow';
            btn.classList.toggle('following', data.status === 'followed');
        }
    }
</script>
@endpush
