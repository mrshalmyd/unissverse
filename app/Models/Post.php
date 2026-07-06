<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'category_id', 'parent_id', 'content',
        'media', 'link_preview', 'visibility', 'is_pinned',
        'is_announcement', 'likes_count', 'replies_count',
        'reposts_count', 'views_count',
    ];

    protected $casts = [
        'media' => 'array',
        'is_pinned' => 'boolean',
        'is_announcement' => 'boolean',
    ];

    // =====================
    // RELATIONSHIPS
    // =====================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function parent()
    {
        return $this->belongsTo(Post::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Post::class, 'parent_id')->latest();
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function reposts()
    {
        return $this->hasMany(Repost::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function hashtags()
    {
        return $this->belongsToMany(Hashtag::class, 'hashtag_post');
    }

    // =====================
    // SCOPES
    // =====================

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    public function scopeForFeed($query, User $user)
    {
        $followingIds = $user->following()->pluck('users.id')->toArray();
        $followingIds[] = $user->id;

        return $query->whereIn('user_id', $followingIds)
            ->whereNull('parent_id')
            ->where('visibility', 'public');
    }

    // =====================
    // HELPERS
    // =====================

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function isRepostedBy(User $user): bool
    {
        return $this->reposts()->where('user_id', $user->id)->exists();
    }

    public function isBookmarkedBy(User $user): bool
    {
        return $this->bookmarks()->where('user_id', $user->id)->exists();
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function getExcerptAttribute(): string
    {
        return \Str::limit($this->content, 100);
    }
}
