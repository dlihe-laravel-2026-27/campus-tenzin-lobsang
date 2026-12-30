<x-layout title="Edit Event">
    <h1 class="mb-4">Edit Event</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('events.update', $event) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="club_id" class="form-label">Club</label>
                    <select name="club_id" id="club_id" class="form-select @error('club_id') is-invalid @enderror">
                        <option value="">Choose a club</option>
                        @foreach ($clubs as $club)
                            <option value="{{ $club->id }}" @selected(old('club_id', $event->club_id) == $club->id)>{{ $club->name }}</option>
                        @endforeach
                    </select>
                    @error('club_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <x-input name="title" label="Title" :value="$event->title" required />

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <x-input name="venue" label="Venue" :value="$event->venue" required />
                <x-input name="event_date" label="Date" type="date" :value="$event->event_date" required />
                <x-input name="event_time" label="Time" type="time" :value="\Carbon\Carbon::parse($event->event_time)->format('H:i')" required />
                <x-input name="capacity" label="Capacity" type="number" :value="$event->capacity" required />

                <button class="btn btn-primary">Save Changes</button>
                <a href="{{ route('events.show', $event) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-layout>
