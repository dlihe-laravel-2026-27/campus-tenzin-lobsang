<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Club;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('club')->withCount('attendees')->get();
        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Event::create($request->validated());

        return redirect()->route('events.index')->with('success', 'Event created');
    }

    public function show(Event $event): View
    {
        $event->load('club', 'attendees');
        $event->loadCount('attendees');

        return view('events.show', [
            'event' => $event,
            'isRegistered' => $event->attendees()->where('user_id', $this->currentStudent()->id)->exists(),
        ]);
    }

    public function edit(Event $event): View
    {
        return view('events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('events.show', $event)->with('success', 'Event updated');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted');
    }
}
