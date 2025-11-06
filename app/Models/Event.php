<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EventDetail;
class Event extends Model
{
    protected $fillable = [
            'title' ,
            'slug',
            'event_date',
            'description',
            'category',
            'location' ,
            'featured_image',
            'status',
            'meta_description',
            'meta_keyword',
    ];


    public function eventDetails(){
    return $this->hasMany(EventDetail::class , 'event_id');
}

public function getFeaturedImageAttribute($value)
{
    return $value ? asset('admin/event_image/' . $value) : null;
}
}
