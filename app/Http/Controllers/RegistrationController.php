<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(): View
    {
        $events = Auth::user()
            ->registeredEvents()
            ->with('club')
            ->orderBy('event_date')
            ->get();

        return view('registrations.index', ['events' => $events]);
    }

    public function store(Event $event): RedirectResponse
    {
        $student = Auth::user();

        if ($event->attendees()->where('user_id', $student->id)->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'Sorry, this event is full.');
        }

        $event->attendees()->attach($student->id);

        return back()->with('success', 'You are registered. See you there!');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->attendees()->detach(Auth::id());

        return back()->with('success', 'Your registration is cancelled.');
    }
}
