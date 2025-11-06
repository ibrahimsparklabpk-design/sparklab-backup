<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class EventDetail extends Model
{
    protected $fillable = ['event_id', 'images'];

    // Automatically append this attribute in API responses
    protected $appends = ['image_url'];

    // Relationship with Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    // Accessor for full image URL
    public function getImageUrlAttribute()
    {
        // Use the actual attribute stored in DB
        return isset($this->attributes['images']) 
            ? asset('admin/event_image/bulk_images/' . $this->attributes['images'])
            : null;
    }
}
