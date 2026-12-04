<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'company', 'content', 'rating', 'avatar', 'is_published', 'sort_order'];

    protected $casts = ['is_published' => 'boolean'];
}
