<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE TABLE friends_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            friend_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            created_at DATETIME,
            updated_at DATETIME,
            UNIQUE (user_id, friend_id),
            CHECK (user_id <> friend_id)
        )');
        DB::statement('CREATE INDEX friends_users_friend_id_index ON friends_users (friend_id)');
    }

    public function down(): void
    {
        Schema::dropIfExists('friends_users');
    }
};
