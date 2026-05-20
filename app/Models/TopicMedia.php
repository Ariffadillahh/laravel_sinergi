<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TopicMedia extends Model
{
    use HasUuids;

    protected $table = 'topic_media';

    protected $fillable = [
        'topic_id',
        'media_path',
        'media_type',
        'original_filename',
    ];

    public function topic()
    {
        return $this->belongsTo(ForumTopic::class, 'topic_id');
    }
}
