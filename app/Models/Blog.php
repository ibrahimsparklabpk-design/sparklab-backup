<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable=[
        'title',
        'slug',
        'description',
        'category',
        'meta_description',
        'meta_keyword',
        'featured_image',
        'status',
    ];

    public function getFeaturedImageAttribute($value)
{
    return $value ? asset('admin/blog_image/' . $value) : null;
}
 
}
