<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'content',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function postMedia()
    {
        return $this->hasMany(PostMedia::class);
    }

    public function comments()
    {
        return $this->hasMany(Commentar::class, 'post_id');
    }

    public function likes()
    {
        return $this->hasMany(LikePost::class, 'post_id');
    }
}
