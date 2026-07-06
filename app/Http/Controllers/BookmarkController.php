<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function index()
    {
        $posts = Auth::user()
            ->bookmarks()
            ->with(['post.user', 'post.category', 'post.likes', 'post.replies'])
            ->latest()
            ->paginate(20)
            ->through(fn($b) => $b->post);

        return view('bookmarks.index', compact('posts'));
    }
}
