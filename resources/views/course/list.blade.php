<x-layouts.app title="Courses">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Courses</h1>
        <p class="mt-1 text-sm text-gray-600">Manage available courses, fees, duration, and difficulty levels.</p>
    </div>

    <div
        class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden"
    >
        <div
            class="p-4 border-b border-gray-200 flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
        >
            <a
                href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
            >
                Create Course
            </a>

            <div
                class="flex flex-col sm:flex-row sm:items-center gap-2 w-full md:w-auto"
            >
                <label
                    for="course-search"
                    class="text-sm font-medium text-gray-700 whitespace-nowrap"
                    >Search:</label
                >
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full md:w-64 bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead
                    class="bg-gray-50 border-b border-gray-200 text-gray-700"
                >
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            SN
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Name
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Duration
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Fee
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Difficulty
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Active
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td
                                class="px-4 py-3 whitespace-nowrap text-gray-600"
                            >
                                {{ $loop->iteration }}
                            </td>
                            <td
                                class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap"
                            >
                                {{ $course->name }}
                            </td>
                            <td
                                class="px-4 py-3 whitespace-nowrap text-gray-600"
                            >
                                {{ $course->duration }} weeks
                            </td>
                            <td
                                class="px-4 py-3 whitespace-nowrap text-gray-600"
                            >
                                {{
                                    number_format(
                                        $course->fee,
                                        2,
                                    )
                                }}
                            </td>
                            <td
                                class="px-4 py-3 whitespace-nowrap text-gray-600"
                            >
                                {{ $course->difficulty }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span
                                    class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}"
                                >
                                    {{
                                        $course->is_active
                                            ? "Yes"
                                            : "No"
                                    }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium"
                                        >View</a
                                    >
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="text-indigo-600 hover:text-indigo-800 font-medium"
                                        >Edit</a
                                    >
                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                        item="course"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="7"
                                class="px-4 py-6 text-center text-gray-500"
                            >
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push ("scripts")
        <script>
            const coursesSearchUrl = @json (route("courses.search"));
            const coursesBaseUrl = @json (url("courses"));
            const searchInput = document.querySelector("#course-search");
            const courseResults = document.querySelector("#course-results");
            let searchTimeout = null;
            let courseController = null;

            function escapeHtml(value) {
                const div = document.createElement("div");
                div.textContent = value ?? "";
                return div.innerHTML;
            }

            function buildTableRow(course, index) {
                const csrfToken =
                    document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content") ?? "";
                const isActiveText = course.is_active ? "Yes" : "No";
                const badgeClass = course.is_active
                    ? "bg-green-100 text-green-800"
                    : "bg-gray-100 text-gray-700";
                const sn = index + 1;

                return `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">${sn}</td>
                                <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${escapeHtml(course.name)}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">${escapeHtml(course.duration)} weeks</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">${Number(course.fee).toFixed(2)}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-600">${escapeHtml(course.difficulty)}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full ${badgeClass}">${isActiveText}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <a href="${coursesBaseUrl}/${course.id}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                                        <a href="${coursesBaseUrl}/${course.id}/edit" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                                        <form action="${coursesBaseUrl}/${course.id}    " method="POST" class="inline" data-confirm-delete data-item-type="course">
                                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 bg-red-600 text-white text-xs sm:text-sm font-medium rounded-md cursor-pointer hover:bg-red-700 transition">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        `;
            }

            async function searchCourses(search) {
                if (courseController) {
                    courseController.abort();
                }
                courseController = new AbortController();

                const params = new URLSearchParams({ search });

                try {
                    const response = await fetch(
                        `${coursesSearchUrl}?${params.toString()}`,
                        {
                            headers: {
                                Accept: "application/json",
                                "X-Requested-With": "XMLHttpRequest",
                            },
                            signal: courseController.signal,
                        },
                    );

                    if (!response.ok) {
                        throw new Error(`Server returned ${response.status}`);
                    }

                    const courses = await response.json();

                    if (courses.length === 0) {
                        courseResults.innerHTML = `
                                    <tr>
                                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                                    </tr>
                                `;
                        return;
                    }

                    courseResults.innerHTML = courses
                        .map((course, index) => buildTableRow(course, index))
                        .join("");
                } catch (error) {
                    if (error.name === "AbortError") return;
                    console.error("Error searching courses:", error);
                    courseResults.innerHTML = `
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-red-600">Something went wrong while searching courses.</td>
                                </tr>
                            `;
                }
            }

            searchInput.addEventListener("input", function () {
                clearTimeout(searchTimeout);
                const term = this.value;
                searchTimeout = setTimeout(() => searchCourses(term), 300);
            });
        </script>
    @endpush
</x-layouts.app>
