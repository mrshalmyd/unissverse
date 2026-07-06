<?php

namespace App\Http\Controllers;

use App\Models\Hashtag;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));
        $tab   = $request->get('tab', 'posts');
        $tag   = $request->get('tag', '');

        $posts    = collect();
        $users    = collect();
        $hashtags = collect();

        if ($tag) {
            $hashtag = Hashtag::where('name', strtolower($tag))->first();
            $posts   = $hashtag
                ? $hashtag->posts()->with(['user', 'category'])->latest()->paginate(20)
                : collect();

            return view('search.index', compact('query', 'tab', 'tag', 'posts', 'users', 'hashtags'));
        }

        if ($query) {
            if ($tab === 'posts' || $tab === 'all') {
                $posts = Post::with(['user', 'category'])
                    ->whereNull('parent_id')
                    ->where('visibility', 'public')
                    ->where('content', 'ilike', '%' . $query . '%')
                    ->latest()
                    ->paginate(20);
            }

            if ($tab === 'users' || $tab === 'all') {
                $users = User::where('name', 'ilike', '%' . $query . '%')
                    ->orWhere('username', 'ilike', '%' . $query . '%')
                    ->orWhere('major', 'ilike', '%' . $query . '%')
                    ->orderByDesc('is_verified')
                    ->paginate(20);
            }

            if ($tab === 'hashtags') {
                $hashtags = Hashtag::where('name', 'ilike', '%' . str_replace('#', '', $query) . '%')
                    ->orderByDesc('posts_count')
                    ->paginate(20);
            }
        }

        // Trending hashtags for sidebar
        $trending = Hashtag::orderByDesc('posts_count')->take(10)->get();

        return view('search.index', compact('query', 'tab', 'tag', 'posts', 'users', 'hashtags', 'trending'));
    }
}
