<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Hashtag;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user) {
            $posts = Post::with(['user', 'category', 'replies.user'])
                ->topLevel()
                ->public()
                ->latest()
                ->paginate(20);
        } else {
            $posts = Post::with(['user', 'category', 'replies.user'])
                ->topLevel()
                ->public()
                ->latest()
                ->paginate(20);
        }

        $categories = Category::orderBy('sort_order')->get();
        $trending = Hashtag::orderByDesc('posts_count')->take(10)->get();

        return view('posts.index', compact('posts', 'categories', 'trending'));
    }

    public function feed()
    {
        $user = Auth::user();
        $posts = Post::with(['user', 'category', 'replies.user'])
            ->forFeed($user)
            ->latest()
            ->paginate(20);

        $categories = Category::orderBy('sort_order')->get();
        $trending = Hashtag::orderByDesc('posts_count')->take(10)->get();

        return view('posts.feed', compact('posts', 'categories', 'trending'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content'     => 'required|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
            'parent_id'   => 'nullable|exists:posts,id',
            'visibility'  => 'nullable|in:public,followers,faculty,private',
            'media.*'     => 'nullable|image|max:5120',
        ]);

        $mediaUrls = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $path = $file->store('posts/media', 'public');
                $mediaUrls[] = $path;
            }
        }

        $post = Post::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'parent_id'   => $request->parent_id,
            'content'     => $request->content,
            'media'       => $mediaUrls ?: null,
            'visibility'  => $request->visibility ?? 'public',
        ]);

        // Extract & save hashtags
        preg_match_all('/#(\w+)/', $request->content, $matches);
        foreach ($matches[1] as $tag) {
            $hashtag = Hashtag::firstOrCreate(['name' => strtolower($tag)]);
            $hashtag->increment('posts_count');
            $post->hashtags()->attach($hashtag->id);
        }

        // Update parent reply count + notify
        if ($post->parent_id) {
            $parentPost = Post::find($post->parent_id);
            if ($parentPost) {
                $parentPost->increment('replies_count');
                if ($parentPost->user_id !== Auth::id()) {
                    $parentPost->user->notify(new \App\Notifications\PostReplied(Auth::user(), $post, $parentPost));
                }
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'post'    => $post->load('user'),
                'message' => 'Post berhasil dibuat!',
            ]);
        }

        return back()->with('success', 'Post berhasil dibuat!');
    }

    public function show(Post $post)
    {
        $post->incrementViews();
        $post->load(['user', 'category', 'replies.user', 'replies.likes', 'hashtags', 'parent.user']);

        $isLiked     = Auth::check() ? $post->isLikedBy(Auth::user()) : false;
        $isReposted  = Auth::check() ? $post->isRepostedBy(Auth::user()) : false;
        $isBookmarked = Auth::check() ? $post->isBookmarkedBy(Auth::user()) : false;

        return view('posts.show', compact('post', 'isLiked', 'isReposted', 'isBookmarked'));
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();

        return back()->with('success', 'Post dihapus.');
    }

    public function like(Post $post)
    {
        $user = Auth::user();
        $liked = $post->likes()->where('user_id', $user->id)->exists();

        if ($liked) {
            $post->likes()->where('user_id', $user->id)->delete();
            $post->decrement('likes_count');
            $status = 'unliked';
        } else {
            $post->likes()->create(['user_id' => $user->id]);
            $post->increment('likes_count');
            $status = 'liked';

            // Notify post owner (not self)
            if ($post->user_id !== $user->id) {
                $post->user->notify(new \App\Notifications\PostLiked($user, $post));
            }
        }

        return response()->json([
            'status'      => $status,
            'likes_count' => $post->fresh()->likes_count,
        ]);
    }

    public function repost(Post $post)
    {
        $user = Auth::user();
        $reposted = $post->reposts()->where('user_id', $user->id)->exists();

        if ($reposted) {
            $post->reposts()->where('user_id', $user->id)->delete();
            $post->decrement('reposts_count');
            $status = 'unreposted';
        } else {
            $post->reposts()->create(['user_id' => $user->id]);
            $post->increment('reposts_count');
            $status = 'reposted';
        }

        return response()->json([
            'status'        => $status,
            'reposts_count' => $post->fresh()->reposts_count,
        ]);
    }

    public function bookmark(Post $post)
    {
        $user = Auth::user();
        $bookmarked = $post->bookmarks()->where('user_id', $user->id)->exists();

        if ($bookmarked) {
            $post->bookmarks()->where('user_id', $user->id)->delete();
            $status = 'removed';
        } else {
            $post->bookmarks()->create(['user_id' => $user->id]);
            $status = 'saved';
        }

        return response()->json(['status' => $status]);
    }
}
