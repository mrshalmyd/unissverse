@props(['post', 'showThread' => false])

@php
    $user = auth()->user();
    $isLiked = $user ? $post->isLikedBy($user) : false;
    $isReposted = $user ? $post->isRepostedBy($user) : false;
    $isBookmarked = $user ? $post->isBookmarkedBy($user) : false;
@endphp

<article class="post-card" data-post-id="{{ $post->id }}">
    <div class="post-avatar-wrap">
        <a href="{{ route('profile.show', $post->user->username) }}" onclick="event.stopPropagation()">
            <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}" class="post-avatar">
        </a>
        @if($showThread && $post->replies_count > 0)
            <div class="post-thread-line"></div>
        @endif
    </div>

    <div class="post-body">
        <div class="post-header">
            <a href="{{ route('profile.show', $post->user->username) }}" class="post-username" onclick="event.stopPropagation()">
                {{ $post->user->name }}
            </a>
            @if($post->user->is_verified)
                <span class="verified-badge" title="Akun Terverifikasi">
                    <i data-lucide="check" size="10" color="white"></i>
                </span>
            @endif
            <span class="post-handle">@{{ $post->user->username }}</span>
            <span class="post-time" title="{{ $post->created_at->format('d M Y H:i') }}">
                {{ $post->created_at->diffForHumans(null, true) }}
            </span>
            @auth
                @if(auth()->id() === $post->user_id)
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onclick="event.stopPropagation()">
                        @csrf @method('DELETE')
                        <button type="submit" class="post-more-btn" onclick="return confirm('Hapus post ini?')" title="Hapus">
                            <i data-lucide="trash-2" size="14"></i>
                        </button>
                    </form>
                @endif
            @endauth
        </div>

        @if($post->category)
            <div class="post-category-tag">
                <span style="color:{{ $post->category->color }}">●</span>
                {{ $post->category->name }}
            </div>
        @endif

        <div class="post-content">{!! \Illuminate\Support\Str::of($post->content)
            ->replaceMatches('/#(\w+)/', '<a href="/explore?tag=$1" class="hashtag" onclick="event.stopPropagation()">#$1</a>')
            ->replaceMatches('/@(\w+)/', '<a href="/@$1" class="mention" onclick="event.stopPropagation()">@$1</a>') !!}</div>

        @if($post->media && count($post->media) > 0)
            <div class="post-media {{ count($post->media) === 1 ? 'one' : 'two' }}">
                @foreach(array_slice($post->media, 0, 4) as $img)
                    <img src="{{ asset('storage/' . $img) }}" alt="Post image" loading="lazy" onclick="event.stopPropagation()">
                @endforeach
            </div>
        @endif

        <div class="post-actions">
            <!-- Like -->
            <button class="post-action-btn {{ $isLiked ? 'liked' : '' }}"
                    data-action="like" data-post-id="{{ $post->id }}">
                <i data-lucide="{{ $isLiked ? 'heart' : 'heart' }}" size="18" class="like-icon"
                   style="{{ $isLiked ? 'fill: var(--red); color: var(--red)' : '' }}"></i>
                <span class="count">{{ $post->likes_count > 0 ? $post->likes_count : '' }}</span>
            </button>

            <!-- Reply -->
            <a href="{{ route('posts.show', $post) }}" class="post-action-btn" onclick="event.stopPropagation()">
                <i data-lucide="message-circle" size="18"></i>
                <span>{{ $post->replies_count > 0 ? $post->replies_count : '' }}</span>
            </a>

            <!-- Repost -->
            <button class="post-action-btn {{ $isReposted ? 'reposted' : '' }}"
                    data-action="repost" data-post-id="{{ $post->id }}">
                <i data-lucide="repeat-2" size="18" class="repost-icon"
                   style="{{ $isReposted ? 'color: var(--green)' : '' }}"></i>
                <span class="count">{{ $post->reposts_count > 0 ? $post->reposts_count : '' }}</span>
            </button>

            <!-- Share / Bookmark -->
            <button class="post-action-btn {{ $isBookmarked ? 'bookmarked' : '' }}"
                    data-action="bookmark" data-post-id="{{ $post->id }}">
                <i data-lucide="bookmark" size="18"
                   style="{{ $isBookmarked ? 'fill: var(--accent); color: var(--accent)' : '' }}"></i>
            </button>

            <!-- Views -->
            <span class="post-action-btn" style="cursor:default;pointer-events:none">
                <i data-lucide="bar-chart-2" size="16"></i>
                <span>{{ $post->views_count > 0 ? number_format($post->views_count) : '' }}</span>
            </span>
        </div>
    </div>
</article>
