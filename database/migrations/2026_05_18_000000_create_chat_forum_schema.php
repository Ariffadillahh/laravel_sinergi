<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_chats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('path_photo', 500)->nullable();
            $table->text('about')->nullable();
            $table->boolean('is_private')->default(false);
            $table->string('access_key')->nullable();
            $table->foreignUuid('owner_id')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('group_chat_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('group_chat_id')->constrained('group_chats');
            $table->foreignUuid('user_id')->constrained('users');
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamp('last_read_at')->useCurrent();
        });

        Schema::create('group_chat_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('group_chat_id')->constrained('group_chats');
            $table->foreignUuid('sender_id')->constrained('users');
            $table->longText('content')->nullable();
            $table->string('path_media', 500)->nullable();
            $table->string('original_filename', 500)->nullable();
            $table->enum('type', ['TEXT', 'IMAGE', 'FILE', 'VIDEO']);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('commentar', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('post_id')->constrained('posts');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->longText('message');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('reply_commentar', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('commentar_id')->constrained('commentar');
            $table->foreignUuid('user_id')->constrained('users');
            $table->longText('message');
            $table->uuid('parent_id')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('parent_id')->references('id')->on('reply_commentar')->onDelete('cascade');
        });

        Schema::create('report', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('target_id');
            $table->enum('target_type', ['POSTINGAN', 'FORUM', 'GROUP']);
            $table->foreignUuid('user_id')->constrained('users');
            $table->string('reason');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('like_post', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('post_id')->constrained('posts')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['post_id', 'user_id']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users');
            $table->enum('type', [
                'MENTION',
                'REPLY_POST',
                'LIKE_POST',
                'LIKE_TOPIC',
                'WARNING',
                'INVITE_FORUM',
                'INVITE_GROUP',
                'KICKED',
                'DELETE',
                'REPLY_COMMENT',
                'ADMIN_INVITE_FORUM',
                'REPORT_RECEIVED'
            ]);
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('forums', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('path_thumbnail', 500)->nullable();
            $table->string('path_photo', 500)->nullable();
            $table->text('about')->nullable();
            $table->boolean('is_private')->default(false);
            $table->string('access_key')->nullable();
            $table->foreignUuid('owner_id')->constrained('users');
            $table->enum('status', ['ACTIVE', 'NONACTIVE'])->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('forum_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('forum_id')->constrained('forums');
            $table->foreignUuid('user_id')->constrained('users');
            $table->timestamp('joined_at')->useCurrent();
            $table->enum('status', ['JOINED', 'PENDING']);
        });

        Schema::create('forum_topics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('forum_id')->constrained('forums')->onDelete('cascade');
            $table->foreignUuid('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->longText('content')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('topic_comments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('topic_id')->constrained('forum_topics')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->longText('message');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('comment_replies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('comment_id')->constrained('topic_comments')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->longText('message');
            $table->uuid('parent_id')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('parent_id')->references('id')->on('comment_replies')->onDelete('cascade');
        });

        Schema::create('topic_media', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('topic_id')->constrained('forum_topics')->onDelete('cascade');
            $table->string('media_path', 500);
            $table->enum('media_type', ['IMAGE', 'FILE']);
            $table->string('original_filename', 500);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('topic_likes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('topic_id')->constrained('forum_topics')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['topic_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topic_likes');
        Schema::dropIfExists('topic_media');
        Schema::dropIfExists('comment_replies');
        Schema::dropIfExists('topic_comments');
        Schema::dropIfExists('forum_topics');
        Schema::dropIfExists('forum_members');
        Schema::dropIfExists('forums');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('like_post');
        Schema::dropIfExists('report');
        Schema::dropIfExists('reply_commentar');
        Schema::dropIfExists('commentar');
        Schema::dropIfExists('group_chat_messages');
        Schema::dropIfExists('group_chat_members');
        Schema::dropIfExists('group_chats');
    }
};
