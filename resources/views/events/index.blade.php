<x-layout title="Campus Events">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold display-5 mb-0">Campus Events</h1>
        @can('create', App\Models\Event::class)
            <a href="{{ route('events.create') }}" class="btn btn-primary">New Event</a>
        @endcan
    </div>

    <div class="row g-4">
        @foreach ($events as $event)
            <div class="col-md-4">
                <div class="card shadow-sm h-100 p-4">
                    <h3 class="fw-semibold mb-2">
                        <a href="{{ route('events.show', $event) }}" class="text-decoration-none">
                            {{ $event->title }}
                        </a>
                    </h3>
                    <p class="text-dark mb-3">{{ $event->description }}</p>

                    <p class="mb-2"><strong>Club:</strong> {{ $event->club->name }}</p>
                    <p class="mb-2"><strong>Venue:</strong> {{ $event->venue }}</p>
                    <p class="mb-2"><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>
                    <p class="mb-2"><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</p>
                    <p class="mb-0">
                        <strong>Registered:</strong>
                        @if ($event->capacity)
                            {{ $event->attendees_count }} / {{ $event->capacity }}
                        @else
                            {{ $event->attendees_count }} (no limit)
                        @endif
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>