<x-layout :title="$club->name">
    <div class="mb-3">
        <a href="{{ route('clubs.index') }}" class="text-decoration-none">&larr; Back to Clubs</a>
    </div>

    <div class="card shadow-sm p-4 mb-4">
        <h1 class="fw-bold display-6 mb-3">{{ $club->name }}</h1>
        <p class="text-dark mb-4">{{ $club->description ?: 'No description yet.' }}</p>

        @can('update', $club)
            <div class="d-flex gap-2">
                <a href="{{ route('clubs.edit', $club) }}" class="btn btn-primary">Edit</a>

                <form action="{{ route('clubs.destroy', $club) }}" method="POST"
                      onsubmit="return confirm('Delete this club? All its events will also be deleted.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Delete</button>
                </form>
            </div>
        @endcan
    </div>

    <h2 class="h4 mb-3">Events by {{ $club->name }}</h2>

    @if ($club->events->isEmpty())
        <p class="text-muted">No events for this club yet.</p>
    @else
        <div class="row g-4">
            @foreach ($club->events as $event)
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 p-4">
                        <h3 class="h5 fw-semibold mb-2">
                            <a href="{{ route('events.show', $event) }}" class="text-decoration-none">
                                {{ $event->title }}
                            </a>
                        </h3>
                        <p class="mb-1"><strong>Venue:</strong> {{ $event->venue }}</p>
                        <p class="mb-0"><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layout>
