<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    protected $fillable = [
        'attachable_type',
        'attachable_id',
        'user_id',
        'original_name',
        'mime_type',
        'size',
        'path',
        'descripcion',
    ];

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }
}
