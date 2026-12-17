<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">
            Student Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</p>
                </div>
            </div>

            <div
                class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap items-center gap-3"
            >
                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 transition"
                >
                    Back
                </a>
                <a
                    href="{{ route('students.edit', $student) }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
                >
                    Edit
                </a>
                <x-delete-form
                    :action="route('students.destroy', $student)"
                    item="student"
                />
            </div>
        </div>
    </div>
</x-layouts.app>
