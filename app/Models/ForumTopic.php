<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ForumTopic extends Model
{
    use HasUuids;

    protected $table = 'forum_topics';

    protected $fillable = [
        'forum_id',
        'user_id',
        'content',
        'is_pinned',
    ];

    public function forum()
    {
        return $this->belongsTo(Forum::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(TopicComment::class, 'topic_id');
    }

    public function media()
    {
        return $this->hasMany(TopicMedia::class, 'topic_id');
    }

    public function likes()
    {
        return $this->hasMany(TopicLike::class, 'topic_id');
    }
}
