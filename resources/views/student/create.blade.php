<x-layouts.app title="Create Student">
    <div class="w-full max-w-2xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">
            Create Student
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <form
                action="{{ route('students.store') }}"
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
                <x-form-input name="phone" label="Phone Number" required />

                <div class="flex flex-wrap items-center gap-3 pt-4">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
                    >
                        Save Student
                    </button>
                    <a
                        href="{{ route('students.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 transition"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
