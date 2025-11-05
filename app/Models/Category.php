<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name','slug'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'category_user');
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'category_post');
    }
}
