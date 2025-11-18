<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Audience extends Model
{
    protected $fillable = ['name', 'slug'];

    // simple mutator for slug
    public static function booted()
    {
        static::creating(function (Audience $audience) {
            if (empty($audience->slug) && ! empty($audience->name)) {
                $audience->slug = Str::slug($audience->name);
            }
        });

        static::updating(function (Audience $audience) {
            if (empty($audience->slug) && ! empty($audience->name)) {
                $audience->slug = Str::slug($audience->name);
            }
        });
    }
}
