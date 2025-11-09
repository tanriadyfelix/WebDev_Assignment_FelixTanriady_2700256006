<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = ['id'];
    
    // Properti yang harus dikonversi otomatis ke tipe data tertentu (Casting)
    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relasi: Satu Post dimiliki oleh satu Category (Belongs To)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    // Relasi: Satu Post dimiliki oleh satu Writer (Belongs To)
    public function writer()
    {
        return $this->belongsTo(Writer::class);
    }
    
    // Untuk Route Model Binding: Menggunakan 'slug' di URL, bukan 'id'
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
