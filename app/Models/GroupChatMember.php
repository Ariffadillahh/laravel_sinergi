<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class GroupChatMember extends Model
{
    use HasUuids;

    protected $table = 'group_chat_members';

    protected $fillable = [
        'group_chat_id',
        'user_id',
        'joined_at',
        'last_read_at',
    ];

    public function groupChat()
    {
        return $this->belongsTo(GroupChat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
