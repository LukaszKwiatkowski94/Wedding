<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'batch_id',
        'original_name',
        'storage_key',
        'mime_type',
        'size_bytes',
        'media_type',
        'guest_name',
    ];

    protected function casts(): array
    {
        return [
            'batch_id' => 'string',
            'size_bytes' => 'integer',
        ];
    }
}
