@extends('layouts.app')

@section('title', 'Following')

@section('content')
    <div class="feed-header">
        <div class="feed-tabs">
            <a href="{{ route('home') }}" class="feed-tab">Semua</a>
            <a href="{{ route('feed') }}" class="feed-tab active">Following</a>
        </div>
    </div>

    <!-- COMPOSE BOX -->
    <div class="compose-box">
        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="compose-avatar">
        <div class="compose-form">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <textarea name="content" class="compose-textarea" placeholder="Apa yang lagi kamu pikirkan?" maxlength="500" rows="2"></textarea>
                <div class="compose-actions">
                    <div></div>
                    <div style="display:flex;align-items:center;gap:12px">
                        <span class="compose-char-count">500</span>
                        <button type="submit" class="btn-post" disabled>Post</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @forelse($posts as $post)
        <x-post-card :post="$post" />
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">👥</div>
            <h3>Belum ada yang diikuti</h3>
            <p>Follow beberapa orang untuk melihat postingan mereka di sini.</p>
            <a href="{{ route('home') }}" style="display:inline-block;margin-top:16px;padding:10px 24px;background:var(--text);color:var(--bg);border-radius:20px;font-weight:600;font-size:14px">
                Jelajahi Semua Post
            </a>
        </div>
    @endforelse

    @if($posts->hasPages())
        <div style="padding:16px;text-align:center">{{ $posts->links() }}</div>
    @endif
@endsection

@section('right-sidebar')
    @if($trending->count())
    <div class="widget">
        <div class="widget-title">🔥 Trending</div>
        @foreach($trending as $tag)
            <div class="trend-item">
                <div class="trend-tag">#{{ $tag->name }}</div>
                <div class="trend-count">{{ number_format($tag->posts_count) }} post</div>
            </div>
        @endforeach
    </div>
    @endif
@endsection
