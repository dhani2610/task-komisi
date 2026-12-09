<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualBalance extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
