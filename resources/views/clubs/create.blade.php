<x-layout title="New Club">
    <h1 class="mb-4">New Club</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('clubs.store') }}" method="POST" novalidate>
                @csrf

                <x-input name="name" label="Name" required />

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('clubs.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-layout>
