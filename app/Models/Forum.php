<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Forum extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'path_thumbnail',
        'path_photo',
        'about',
        'is_private',
        'access_key',
        'owner_id',
        'status',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members()
    {
        return $this->hasMany(ForumMember::class);
    }

    public function topics()
    {
        return $this->hasMany(ForumTopic::class);
    }
}
