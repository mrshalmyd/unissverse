@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="feed-header">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0">
            <span style="font-size:17px;font-weight:700">Notifikasi</span>
            @if($notifications->where('read_at', null)->count())
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:var(--accent);font-size:13px;font-family:'Sora',sans-serif;cursor:pointer">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>
    </div>

    @forelse($notifications as $notif)
        @php
            $data = is_array($notif->data) ? $notif->data : json_decode($notif->data, true);
            $isUnread = is_null($notif->read_at);
        @endphp
        <div style="display:flex;gap:12px;padding:14px 16px;border-bottom:1px solid var(--border);{{ $isUnread ? 'background:rgba(167,139,250,0.04)' : '' }}">
            <!-- Icon -->
            <div style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:18px;background:var(--bg-3)">
                @switch($notif->type)
                    @case('App\Notifications\PostLiked') ❤️ @break
                    @case('App\Notifications\PostReplied') 💬 @break
                    @case('App\Notifications\UserFollowed') 👤 @break
                    @case('App\Notifications\PostReposted') 🔁 @break
                    @default 🔔
                @endswitch
            </div>
            <div style="flex:1">
                <div style="font-size:14px;line-height:1.5">
                    {{ $data['message'] ?? 'Notifikasi baru' }}
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:3px">
                    {{ $notif->created_at->diffForHumans() }}
                </div>
            </div>
            @if($isUnread)
                <div style="width:8px;height:8px;border-radius:50%;background:var(--accent);margin-top:6px;flex-shrink:0"></div>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">🔔</div>
            <h3>Belum ada notifikasi</h3>
            <p>Aktivitas terbaru akan muncul di sini</p>
        </div>
    @endforelse

    @if($notifications->hasPages())
        <div style="padding:16px;text-align:center">{{ $notifications->links() }}</div>
    @endif
@endsection
