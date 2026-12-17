<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">
            Edit Course
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <form
                action="{{ route('courses.update', $course) }}"
                method="POST"
                class="space-y-4"
            >
                @csrf
                @method ("PUT")

                <x-form-input
                    name="name"
                    label="Course Name"
                    :value="$course->name"
                    required
                />
                <x-form-input
                    name="duration"
                    label="Duration (weeks)"
                    type="number"
                    :value="$course->duration"
                    required
                />
                <x-form-input
                    name="fee"
                    label="Fee"
                    type="number"
                    step="0.01"
                    :value="$course->fee"
                    required
                />

                <x-form-select
                    name="difficulty"
                    label="Difficulty"
                    :options="[
                        'Easy' => 'Easy',
                        'Medium' => 'Medium',
                        'Hard' => 'Hard',
                    ]"
                    :selected="$course->difficulty"
                />

                <div class="flex items-center gap-2 pt-1">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        @checked (old("is_active", $course->is_active))
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                    <label
                        for="is_active"
                        class="text-sm font-medium text-gray-700"
                        >Active</label
                    >
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-4">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
                    >
                        Update Course
                    </button>
                    <a
                        href="{{ route('courses.index') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 transition"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
