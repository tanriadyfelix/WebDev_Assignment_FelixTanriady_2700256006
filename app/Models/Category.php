<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ['id'];

    // Relasi: Satu Category memiliki banyak Post (One-to-Many)
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    
    // Untuk Route Model Binding: Menggunakan 'slug' di URL, bukan 'id'
    public function getRouteKeyName()
    {
        return 'slug';
    }

}
