<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TopicComment extends Model
{
    use HasUuids;

    protected $table = 'topic_comments';

    protected $fillable = [
        'topic_id',
        'user_id',
        'message',
    ];

    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(CommentReply::class, 'comment_id');
    }
}
