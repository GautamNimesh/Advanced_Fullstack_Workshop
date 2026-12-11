<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <div class="table-toolbar">
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

        <div class="search-box">
            <label for="course-search">Search:</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @push('scripts')
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout = null;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course, index) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const isActiveText = course.is_active ? 'Yes' : 'No';
            const sn = index + 1;

            return `
                <tr>
                    <td>${sn}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${isActiveText}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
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
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Server returned ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map((course, index) => buildTableRow(course, index)).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Error searching courses:', error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">Something went wrong while searching courses.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const term = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(term);
            }, 300);
        });
    </script>
    @endpush
</x-layouts.app>