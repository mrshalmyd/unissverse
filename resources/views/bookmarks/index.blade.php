@extends('layouts.app')

@section('title', 'Disimpan')

@section('content')
    <div class="feed-header">
        <div style="display:flex;align-items:center;gap:16px;padding:12px 0">
            <span style="font-size:17px;font-weight:700">Disimpan</span>
        </div>
    </div>

    @forelse($posts as $post)
        @if($post)
            <x-post-card :post="$post" />
        @endif
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">🔖</div>
            <h3>Belum ada yang disimpan</h3>
            <p>Tap ikon bookmark di postingan untuk menyimpannya di sini.</p>
        </div>
    @endforelse

    @if(method_exists($posts, 'hasPages') && $posts->hasPages())
        <div style="padding:16px;text-align:center">{{ $posts->links() }}</div>
    @endif
@endsection
