<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Feelings extends Model
{
    use HasFactory;

     protected $fillable = [
        'name',
        'slug',
        'is_active'
    ];
    // Automatically generate slug from name when saving
     protected static function boot()
    {
        parent::boot();

        static::saving(function ($feeling) {
            $feeling->slug = Str::slug($feeling->name);
        });
    }
}
