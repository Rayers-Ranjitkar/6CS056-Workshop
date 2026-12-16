<x-layouts.app title="Register">

    <div class="flex flex-1 items-center justify-center">

        <div class="w-full max-w-md bg-white border border-gray-200
                    rounded-lg shadow-sm p-6">

            <h1 class="text-2xl font-bold mb-6">
                Register
            </h1>

            @if ($errors->any())
                <div class="mb-4 text-red-600 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">

                @csrf

                <x-form-input
                    name="name"
                    label="Name"
                    required
                />

                <x-form-input
                    name="email"
                    label="Email"
                    type="email"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    required
                />

                <button type="submit"
                        class="w-full bg-blue-600 text-white px-4 py-2
                               rounded-md hover:bg-blue-700 cursor-pointer">
                    Register
                </button>

            </form>

            <p class="mt-4 text-sm text-center text-gray-600">
                Already have an account?

                <a href="{{ route('login') }}"
                   class="text-blue-600 hover:underline">
                    Login
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>