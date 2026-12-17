<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto py-8">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h1 class="text-2xl font-bold text-gray-900 text-center mb-6">
                Register
            </h1>

            <form
                action="{{ route('register') }}"
                method="POST"
                class="space-y-4"
            >
                @csrf

                <x-form-input name="name" label="Full Name" required />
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
                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    required
                />

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
                >
                    Create Account
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Already have an account?
                <a
                    href="{{ route('login') }}"
                    class="text-blue-600 hover:text-blue-800 font-medium"
                    >Login</a
                >
            </p>
        </div>
    </div>
</x-layouts.app>
