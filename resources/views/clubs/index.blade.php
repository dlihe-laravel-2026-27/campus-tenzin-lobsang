<x-layout title="Clubs">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold display-5 mb-0">Clubs</h1>
        @can('create', App\Models\Club::class)
            <a href="{{ route('clubs.create') }}" class="btn btn-primary">New Club</a>
        @endcan
    </div>

    <div class="row g-4">
        @foreach ($clubs as $club)
            <div class="col-md-4">
                <div class="card shadow-sm h-100 p-4">
                    <h3 class="fw-semibold mb-2">
                        <a href="{{ route('clubs.show', $club) }}" class="text-decoration-none">
                            {{ $club->name }}
                        </a>
                    </h3>
                    <p class="text-dark mb-3">{{ $club->description ?: 'No description yet.' }}</p>
                    <p class="mb-0 text-muted"><strong>Events:</strong> {{ $club->events_count }}</p>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>
