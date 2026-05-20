<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class GroupChat extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'path_photo',
        'about',
        'is_private',
        'access_key',
        'owner_id',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->hasMany(GroupChatMember::class);
    }

    public function messages()
    {
        return $this->hasMany(GroupChatMessage::class);
    }
}
