<x-layout :title="$event->title">
    <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Back to Events</a>

    <div class="card">
        <div class="card-body p-4">
            <span class="badge text-bg-warning mb-2">{{ $event->club->name }}</span>
            <h1 class="card-title mb-3">{{ $event->title }}</h1>

            <p class="mb-1"><strong>Club:</strong> {{ $event->club->name }}</p>
            <p class="mb-1"><strong>Venue:</strong> {{ $event->venue }}</p>
            {{-- starts_at is cast to a Carbon datetime in App\Models\Event. --}}
            <p class="mb-1"><strong>Date:</strong> {{ $event->starts_at->format('D j M Y, g:i A') }}</p>
            <p class="mb-3"><strong>Places:</strong> {{ $event->capacity ?? 'Unlimited' }}</p>

            <hr>

            <p class="card-text mb-0">{{ $event->description }}</p>
        </div>
    </div>
</x-layout>
