<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasUuids;

    protected $fillable = [
        'target_id',
        'target_type',
        'user_id',
        'reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
