<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Full-text search index on posts (PostgreSQL)
        DB::statement("
            ALTER TABLE posts
            ADD COLUMN IF NOT EXISTS search_vector tsvector
            GENERATED ALWAYS AS (
                to_tsvector('indonesian', coalesce(content, ''))
            ) STORED
        ");

        DB::statement("
            CREATE INDEX IF NOT EXISTS posts_search_idx
            ON posts USING GIN (search_vector)
        ");

        // Index for fast user lookup
        DB::statement("
            CREATE INDEX IF NOT EXISTS users_name_trgm_idx
            ON users USING gin (name gin_trgm_ops)
        ") ;

        // Composite index for feed query performance
        Schema::table('posts', function (Blueprint $table) {
            $table->index(['visibility', 'parent_id', 'created_at'], 'posts_feed_idx');
        });
    }

    public function down(): void
    {
        DB::statement("DROP INDEX IF EXISTS posts_search_idx");
        DB::statement("DROP INDEX IF EXISTS users_name_trgm_idx");

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('posts_feed_idx');
        });

        DB::statement("ALTER TABLE posts DROP COLUMN IF EXISTS search_vector");
    }
};
