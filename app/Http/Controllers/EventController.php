<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $events = Event::latest()->get();
        return view('admin.events.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'event_date'  => 'required|date',
            'nepali_date' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|url|max:2048',
        ]);

        Event::create($request->only('title', 'event_date', 'nepali_date', 'description', 'image'));

        return redirect()->route('admin.events.create')
                         ->with('success', 'Event "' . $request->title . '" created successfully!');
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'event_date'  => 'required|date',
            'nepali_date' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|url|max:2048',
        ]);

        $event->update($request->only('title', 'event_date', 'nepali_date', 'description', 'image'));

        return redirect()->route('admin.events.create')
                         ->with('success', 'Event "' . $request->title . '" updated successfully!');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $title = $event->title;
        $event->delete();

        return redirect()->route('admin.events.create')
                         ->with('success', 'Event "' . $title . '" deleted successfully!');
    }

    public function edit($id)
    {
        $event  = Event::findOrFail($id);
        $events = Event::latest()->get();
        return view('admin.events.create', compact('events', 'event'));
    }
}
