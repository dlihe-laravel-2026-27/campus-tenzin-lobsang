<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Club;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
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
        Gate::authorize('create', Event::class);

        return view('events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $data = $request->validated();
        $data['user_id'] = Auth::id();

        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Event created');
    }

    public function show(Event $event): View
    {
        $event->load('club', 'attendees');
        $event->loadCount('attendees');

        return view('events.show', [
            'event' => $event,
            'isRegistered' => Auth::check() && $event->attendees()->where('user_id', Auth::id())->exists(),
        ]);
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);

        return view('events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $event->update($request->validated());

        return redirect()->route('events.show', $event)->with('success', 'Event updated');
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('delete', $event);

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted');
    }
}
