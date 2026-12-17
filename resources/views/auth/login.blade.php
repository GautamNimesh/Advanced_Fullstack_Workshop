<x-layouts.app title="Login">
    <div class="w-full max-w-md mx-auto py-8">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-900 text-center mb-6">
                Login
            </h1>

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <x-form-input
                    name="email"
                    label="Email Address"
                    type="email"
                    required
                />
                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
                >
                    Log In
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Don't have an account?
                <a
                    href="{{ route('register') }}"
                    class="text-blue-600 hover:text-blue-800 font-medium"
                    >Register</a
                >
            </p>
        </div>
    </div>
</x-layouts.app>
