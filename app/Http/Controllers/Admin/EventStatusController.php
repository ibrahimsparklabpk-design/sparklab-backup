<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventStatusController extends Controller
{
    public function status($id){
        $events = Event::find($id);
        $events->status = !$events->status;
        $events->save();

        return redirect()->back()->with('success' , 'status update successfully');

    }
}
