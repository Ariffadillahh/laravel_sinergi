<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PostMedia extends Model
{
    use HasUuids;
    
    protected $fillable = [
        'post_id',
        'media_path',
        'media_type'
    ];

    public function post()
    {
        return $this->belongsTo(Posts::class);
    }
}
