<x-layout title="Register">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Create an account</h1>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <x-input name="name" label="Name" />
                        <x-input name="email" label="Email" type="email" />
                        <x-input name="password" label="Password" type="password" />
                        {{-- The 'confirmed' rule compares password with password_confirmation. --}}
                        <x-input name="password_confirmation" label="Confirm password" type="password" />

                        <button class="btn btn-primary w-100">Register</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        Already have an account? <a href="{{ route('login') }}">Log in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
