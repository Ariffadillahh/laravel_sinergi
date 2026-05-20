<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class GroupChatMessage extends Model
{
    use HasUuids;

    protected $table = 'group_chat_messages';

    protected $fillable = [
        'group_chat_id',
        'sender_id',
        'content',
        'path_media',
        'original_filename',
        'type',
    ];

    public function groupChat()
    {
        return $this->belongsTo(GroupChat::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
