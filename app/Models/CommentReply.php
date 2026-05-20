<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class CommentReply extends Model
{
    use HasUuids;

    protected $table = 'comment_replies';

    protected $fillable = [
        'comment_id',
        'user_id',
        'message',
        'parent_id',
    ];

    public function comment()
    {
        return $this->belongsTo(TopicComment::class, 'comment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
