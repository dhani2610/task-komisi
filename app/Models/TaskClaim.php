<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskClaim extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}

