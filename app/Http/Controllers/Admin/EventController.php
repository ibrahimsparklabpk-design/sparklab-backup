<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventDetail;
use Validator;
use Illuminate\Support\Facades\File;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.event.index', compact('events'));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required',
            'event_date' => 'required',
            'description' => 'required',
            'location' => 'required',
            'category' => 'required',
            'status' => 'required',
            'featured_image' => 'required',
        ]);

        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        }

        $fillname = null;
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $fillname = md5($file->getClientOriginalName()) . "_" . time() . "." . $file->getClientOriginalExtension();
            $file->move(public_path('admin/event_image'), $fillname);
        }

        $event = Event::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'event_date' => $request->event_date,
            'description' => $request->description,
            'category' => $request->category,
            'location' => $request->location,
            'featured_image' => $fillname,
            'status' => $request->status,
            'meta_description' => $request->meta_description,
            'meta_keyword' => $request->meta_keyword,
        ]);

        // Bulk images
        if ($request->hasFile('images')) {
            $directory = public_path('admin/event_image/bulk_images');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            foreach ($request->file('images') as $file) {
                $filename = md5($file->getClientOriginalName()) . "_" . date('d_m_y') . "_" . time() . "." . $file->getClientOriginalExtension();
                $file->move($directory, $filename);

                EventDetail::create([
                    'event_id' => $event->id,
                    'images'   => $filename,
                ]);
            }
        }

        return redirect()->route('event.index')->with('success', 'Event created successfully!');
    }

    public function edit(string $id)
    {
        $events = Event::with('eventDetails')->findOrFail($id);
        return view('admin.event.edit', compact('events'));
    }

   public function update(Request $request, string $id)
{
    $events = Event::findOrFail($id); // sabse pehle yeh line zaroor chahiye

    $validation = Validator::make($request->all(), [
        'title' => 'required',
        'slug' => 'required',
        'event_date' => 'required',
        'description' => 'required',
        'location' => 'required',
        'category' => 'required',
        'status' => 'required',
    ]);

    if ($validation->fails()) {
        return redirect()->back()->withErrors($validation)->withInput();
    }

    // Yeh line important hai — sirf filename milta hai, URL nahi
    $oldImage = $events->getRawOriginal('featured_image');

    $fillname = $oldImage;
    if ($request->hasFile('featured_image')) {
        $file = $request->file('featured_image');
        $newName = md5($file->getClientOriginalName()) . "_" . time() . "_" . date('y_m_d') . "." . $file->getClientOriginalExtension();
        $file->move(public_path('admin/event_image'), $newName);

        // Purani image delete kar
        $oldPath = public_path('admin/event_image/' . $oldImage);
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }

        $fillname = $newName;
    }

    $events->update([
        'title' => $request->title,
        'slug' => $request->slug,
        'event_date' => $request->event_date,
        'description' => $request->description,
        'category' => $request->category,
        'location' => $request->location,
        'featured_image' => $fillname,
        'status' => $request->status,
        'meta_description' => $request->meta_description,
        'meta_keyword' => $request->meta_keyword,
    ]);

    // bulk image update
    if ($request->hasFile('images')) {
        $directory = public_path('admin/event_image/bulk_images');

        // old bulk delete
        foreach ($events->eventDetails as $detail) {
            if ($detail->images) {
                File::delete($directory . '/' . $detail->images);
            }
            $detail->delete();
        }

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        foreach ($request->file('images') as $file) {
            $filename = md5($file->getClientOriginalName()) . "_" . date('d_m_y') . "_" . time() . "." . $file->getClientOriginalExtension();
            $file->move($directory, $filename);

            EventDetail::create([
                'event_id' => $events->id,
                'images' => $filename,
            ]);
        }
    }

    return redirect()->route('event.index')->with('success', 'Event updated successfully!');
}

   public function destroy(string $id)
{
    $events = Event::findOrFail($id);

    // sirf filename lo
    $currentimage = $events->getRawOriginal('featured_image');

    if ($currentimage && File::exists(public_path("admin/event_image/" . $currentimage))) {
        File::delete(public_path("admin/event_image/" . $currentimage));
    }

    foreach ($events->eventDetails as $detail) {
        if ($detail->images) {
            File::delete(public_path("admin/event_image/bulk_images/" . $detail->images));
        }
        $detail->delete();
    }

    $events->delete();

    return redirect()->route('event.index')->with('success', 'Event deleted successfully!');
}
}
