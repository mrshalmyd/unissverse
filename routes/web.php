<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =============================================
// PUBLIC ROUTES
// =============================================
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/explore', [SearchController::class, 'index'])->name('explore');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Post Detail (public)
Route::get('/post/{post}', [PostController::class, 'show'])->name('posts.show');

// Profile (public)
Route::get('/@{user:username}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/@{user:username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
Route::get('/@{user:username}/following', [ProfileController::class, 'following'])->name('profile.following');

// =============================================
// AUTHENTICATED ROUTES
// =============================================
Route::middleware('auth')->group(function () {
    // Feed
    Route::get('/feed', [PostController::class, 'feed'])->name('feed');

    // Posts
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Post actions
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::post('/posts/{post}/repost', [PostController::class, 'repost'])->name('posts.repost');
    Route::post('/posts/{post}/bookmark', [PostController::class, 'bookmark'])->name('posts.bookmark');

    // Profile edit
    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Follow
    Route::post('/@{user:username}/follow', [ProfileController::class, 'follow'])->name('profile.follow');

    // Bookmarks
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks');

    // Notifications
    Route::get('/notifications',           [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::get('/notifications/count',     [NotificationController::class, 'unreadCount'])->name('notifications.count');

    // User suggestions
    Route::get('/api/suggestions', [UserController::class, 'suggestions'])->name('users.suggestions');
});
