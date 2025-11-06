<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventDetail;

class EventController extends Controller
{
    // Get all active events
    public function index()
    {
        $events = Event::with('eventDetails')->where('status', 1)->get();
        return response()->json($events);
    }

    // Get single event by slug
public function show($slug)
{
    // Eager load 'eventDetails'
    $event = Event::with('eventDetails')->where('slug', $slug)->firstOrFail();

    return response()->json($event);
}

}
