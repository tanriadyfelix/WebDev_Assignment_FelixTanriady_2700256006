<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Writer extends Model
{
    protected $guarded = ['id'];

    // Relasi: Satu Writer memiliki banyak Post (One-to-Many)
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
