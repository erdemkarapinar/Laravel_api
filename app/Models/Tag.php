<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{   
    protected $fillable = [
        'name',
        'slug',
        'type',
        'order_column',
    ];

    public function documents()
    {
        return $this->belongsToMany(Post::class);
    }
}
