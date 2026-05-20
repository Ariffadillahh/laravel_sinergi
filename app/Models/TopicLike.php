<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TopicLike extends Model
{
    use HasUuids;

    protected $table = 'topic_likes';

    protected $fillable = [
        'topic_id',
        'user_id',
    ];

    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
