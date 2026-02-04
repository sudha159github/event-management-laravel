<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Booking;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('events.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'event_date' => 'required',
            'location' => 'required',
            'ticket_price' => 'required|numeric',
            'available_seats' => 'required|integer'
        ]);

        Event::create($request->only([
            'name',
            'description',
            'event_date',
            'location',
            'ticket_price',
            'available_seats'
        ]));

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $this->authorizeAdmin();
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'event_date' => 'required',
            'location' => 'required',
            'ticket_price' => 'required|numeric',
            'available_seats' => 'required|integer'
        ]);

        $event->update($request->only([
            'name',
            'description',
            'event_date',
            'location',
            'ticket_price',
            'available_seats'
        ]));

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully');
    }

    public function destroy(Event $event)
    {
        $this->authorizeAdmin();
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully');
    }

    public function book(Request $request, Event $event)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($event->available_seats < $request->quantity) {
            return back()->with('error', 'Not enough seats available');
        }

        Booking::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'quantity' => $request->quantity,
        ]);

        $event->decrement('available_seats', $request->quantity);

        return back()->with('success', 'Event booked successfully!');
    }

    private function authorizeAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }
}
