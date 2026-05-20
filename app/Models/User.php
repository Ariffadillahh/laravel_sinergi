<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids, HasApiTokens;

    protected $fillable = [
        'username',
        'personal_number',
        'password',
        'full_name',
        'tahun_masuk',
        'prodi',
        'email',
        'path_photo',
        'jenjang_studi',
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts()
    {
        return $this->hasMany(Posts::class);
    }

    public function groupChats()
    {
        return $this->hasMany(GroupChat::class, 'owner_id');
    }

    public function groupChatMembers()
    {
        return $this->hasMany(GroupChatMember::class);
    }

    public function groupChatMessages()
    {
        return $this->hasMany(GroupChatMessage::class, 'sender_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function forums()
    {
        return $this->hasMany(Forum::class, 'owner_id');
    }

    public function forumMembers()
    {
        return $this->hasMany(ForumMember::class);
    }

    public function forumTopics()
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function topicComments()
    {
        return $this->hasMany(TopicComment::class);
    }

    public function commentReplies()
    {
        return $this->hasMany(CommentReply::class);
    }

    public function likePosts()
    {
        return $this->hasMany(LikePost::class);
    }

    public function topicLikes()
    {
        return $this->hasMany(TopicLike::class);
    }
}
