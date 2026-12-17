<x-layouts.app title="Course Details">
    <div class="w-full max-w-3xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">
            Course Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm font-medium text-gray-500">Course Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{
                        number_format(
                            $course->fee,
                            2,
                        )
                    }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{
                        $course->is_active
                            ? "Active"
                            : "Inactive"
                    }}</p>
                </div>
            </div>

            <div
                class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap items-center gap-3"
            >
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 transition"
                >
                    Back
                </a>
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
                >
                    Edit
                </a>
                <x-delete-form
                    :action="route('courses.destroy', $course)"
                    item="course"
                />
            </div>
        </div>
    </div>
</x-layouts.app>
