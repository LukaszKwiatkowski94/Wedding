<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleEvent extends Model
{
    protected $fillable = ['starts_at', 'title', 'location', 'description'];

    protected function casts(): array
    {
        return ['starts_at' => 'immutable_datetime'];
    }
}
