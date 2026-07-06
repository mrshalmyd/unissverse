<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $posts = $user->posts()
            ->whereNull('parent_id')
            ->with(['user', 'category', 'replies.user'])
            ->latest()
            ->paginate(20);

        $isFollowing = Auth::check() ? Auth::user()->isFollowing($user) : false;
        $isOwnProfile = Auth::check() && Auth::id() === $user->id;

        return view('profile.show', compact('user', 'posts', 'isFollowing', 'isOwnProfile'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'username' => 'required|string|max:30|alpha_dash|unique:users,username,' . $user->id,
            'bio'     => 'nullable|string|max:160',
            'website' => 'nullable|url|max:255',
            'avatar'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->update([
            'name'     => $request->name,
            'username' => $request->username,
            'bio'      => $request->bio,
            'website'  => $request->website,
        ]);

        if ($user->avatar && $request->hasFile('avatar')) {
            $user->save();
        }

        return redirect()->route('profile.show', $user->username)->with('success', 'Profil berhasil diperbarui!');
    }

    public function follow(User $user)
    {
        $authUser = Auth::user();

        if ($authUser->id === $user->id) {
            return response()->json(['error' => 'Tidak bisa follow diri sendiri'], 400);
        }

        if ($authUser->isFollowing($user)) {
            $authUser->following()->detach($user->id);
            $status = 'unfollowed';
        } else {
            $authUser->following()->attach($user->id);
            $status = 'followed';

            // Notify followed user
            $user->notify(new \App\Notifications\UserFollowed($authUser));
        }

        return response()->json([
            'status'           => $status,
            'followers_count'  => $user->fresh()->followers_count,
        ]);
    }

    public function followers(User $user)
    {
        $followers = $user->followers()->paginate(20);
        return view('profile.followers', compact('user', 'followers'));
    }

    public function following(User $user)
    {
        $following = $user->following()->paginate(20);
        return view('profile.following', compact('user', 'following'));
    }
}
