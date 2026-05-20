<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ForumMember extends Model
{
    use HasUuids;

    protected $table = 'forum_members';

    protected $fillable = [
        'forum_id',
        'user_id',
        'joined_at',
        'status',
    ];

    public function forum()
    {
        return $this->belongsTo(Forum::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
