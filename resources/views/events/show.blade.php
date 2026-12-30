<x-layout :title="$event->title">
    <div class="mb-3">
        <a href="{{ route('events.index') }}" class="text-decoration-none">&larr; Back to Events</a>
    </div>

    <div class="card shadow-sm p-4">
        <h1 class="fw-bold display-6 mb-3">{{ $event->title }}</h1>

        <p class="mb-2"><strong>Club:</strong> {{ $event->club->name }}</p>
        <p class="mb-2"><strong>Venue:</strong> {{ $event->venue }}</p>
        <p class="mb-2"><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>
        <p class="mb-3">
            <strong>Registered:</strong>
            @if ($event->capacity)
                {{ $event->attendees_count }} / {{ $event->capacity }}
            @else
                {{ $event->attendees_count }} (no limit)
            @endif
        </p>

        <p class="text-dark mb-4">{{ $event->description }}</p>

        <h2 class="h5 mt-2">Who is coming</h2>
        <ul class="mb-4">
            @forelse ($event->attendees as $attendee)
                <li>{{ $attendee->name }}</li>
            @empty
                <li class="text-muted">Nobody yet. Be the first!</li>
            @endforelse
        </ul>

        <div class="mb-4">
            @auth
                @if ($isRegistered)
                    <form action="{{ route('registrations.destroy', $event) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <span class="badge text-bg-success me-2">You are registered</span>
                        <button class="btn btn-outline-secondary btn-sm">Cancel registration</button>
                    </form>
                @elseif ($event->isFull())
                    <button type="button" class="btn btn-secondary" disabled>This event is full</button>
                @else
                    <form action="{{ route('registrations.store', $event) }}" method="POST">
                        @csrf
                        <button class="btn btn-success">Register</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Log in to register</a>
            @endauth
        </div>

        @can('update', $event)
            <div class="d-flex gap-2">
                <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">Edit</a>

                <form action="{{ route('events.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Delete this event?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Delete</button>
                </form>
            </div>
        @endcan
    </div>
</x-layout>
