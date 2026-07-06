<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Suggested users to follow (shown in right sidebar)
     */
    public function suggestions()
    {
        $user = Auth::user();

        $followingIds = $user->following()->pluck('users.id')->toArray();
        $followingIds[] = $user->id;

        $suggestions = User::whereNotIn('id', $followingIds)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(5)
            ->get();

        return response()->json($suggestions->map(fn($u) => [
            'id'          => $u->id,
            'name'        => $u->name,
            'username'    => $u->username,
            'avatar_url'  => $u->avatar_url,
            'is_verified' => $u->is_verified,
            'role_label'  => $u->role_label,
        ]));
    }
}
