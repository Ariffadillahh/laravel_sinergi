<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Commentar extends Model
{
    use HasUuids;

    protected $table = 'commentar';

    protected $fillable = [
        'post_id',
        'user_id',
        'message',
    ];

    public function post()
    {
        return $this->belongsTo(Posts::class, 'post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(ReplyCommentar::class, 'commentar_id');
    }
}
