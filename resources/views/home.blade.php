<x-layout title="Home">
    <h1>Welcome to Campus Events</h1>
    <p class="lead">Find out what is happening on campus.</p>
    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('events.index') }}" class="btn btn-primary">Browse Events</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-secondary">Contact Us</a>
    </div>
</x-layout>
