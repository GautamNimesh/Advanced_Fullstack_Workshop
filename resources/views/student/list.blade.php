<x-layouts.app title="Students">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Students</h1>
        <p class="mt-1 text-sm text-gray-600">View, search, and manage registered students.</p>
    </div>

    <div
        class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden"
    >
        <div
            class="p-4 border-b border-gray-200 flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
        >
            <a
                href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-blue-700 transition"
            >
                Create Student
            </a>

            <div
                class="flex flex-col sm:flex-row sm:items-center gap-2 w-full md:w-auto"
            >
                <label
                    for="student-search"
                    class="text-sm font-medium text-gray-700 whitespace-nowrap"
                    >Search:</label
                >
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="block w-full md:w-64 bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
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
                            Email
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Phone
                        </th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div
            id="student-pagination"
            class="p-4 border-t border-gray-200 flex items-center gap-3"
        >
            <button
                id="prev-btn"
                type="button"
                class="px-3 py-2 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
            >
                Previous
            </button>
            <span id="page-info" class="text-sm text-gray-600 font-medium"
                >Page 1</span
            >
            <button
                id="next-btn"
                type="button"
                class="px-3 py-2 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition"
            >
                Next
            </button>
        </div>
    </div>

    @push ("scripts")
        <script>
            const studentsDataUrl = @json (route("students.data"));
            const studentsBaseUrl = @json (url("students"));
            const studentSearchInput = document.querySelector("#student-search");
            const studentTableBody = document.querySelector("#student-table-body");
            const prevBtn = document.querySelector("#prev-btn");
            const nextBtn = document.querySelector("#next-btn");
            const pageInfo = document.querySelector("#page-info");

            let currentPage = 1;
            let currentSearch = "";
            let studentTimeout = null;
            let studentController = null;

            function escapeHtml(value) {
                const div = document.createElement("div");
                div.textContent = value ?? "";
                return div.innerHTML;
            }

            function renderStudents(data) {
                if (!data.students || data.students.length === 0) {
                    return `
                                                        <tr>
                                                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                                                        </tr>
                                                    `;
                }

                const csrfToken =
                    document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content") ?? "";
                const perPage = 10;
                const startSn = ((data.current_page ?? 1) - 1) * perPage;

                return data.students
                    .map(
                        (student, index) => `
                                                    <tr class="hover:bg-gray-50 transition">
                                                        <td class="px-4 py-3 whitespace-nowrap text-gray-600">${startSn + index + 1}</td>
                                                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${escapeHtml(student.name)}</td>
                                                        <td class="px-4 py-3 whitespace-nowrap text-gray-600">${escapeHtml(student.email)}</td>
                                                        <td class="px-4 py-3 whitespace-nowrap text-gray-600">${escapeHtml(student.phone)}</td>
                                                        <td class="px-4 py-3 whitespace-nowrap">
                                                            <div class="flex items-center gap-3">
                                                                <a href="${studentsBaseUrl}/${student.id}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                                                                <a href="${studentsBaseUrl}/${student.id}/edit" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                                                                <form action="${studentsBaseUrl}/${student.id}" method="POST" class="inline" data-confirm-delete data-item-type="student">
                                                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                    <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 bg-red-600 text-white text-xs sm:text-sm font-medium rounded-md cursor-pointer hover:bg-red-700 transition">Delete</button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                `,
                    )
                    .join("");
            }

            async function loadStudents(page = 1, search = "") {
                if (studentController) {
                    studentController.abort();
                }
                studentController = new AbortController();

                const params = new URLSearchParams({ page, search });

                try {
                    const response = await fetch(
                        `${studentsDataUrl}?${params.toString()}`,
                        {
                            headers: {
                                Accept: "application/json",
                                "X-Requested-With": "XMLHttpRequest",
                            },
                            signal: studentController.signal,
                        },
                    );

                    if (!response.ok) {
                        throw new Error(`Server returned ${response.status}`);
                    }

                    const data = await response.json();
                    currentPage = data.current_page;
                    studentTableBody.innerHTML = renderStudents(data);
                    pageInfo.textContent = `Page ${data.current_page}`;
                    prevBtn.disabled = data.current_page <= 1;
                    nextBtn.disabled = !data.has_more;
                } catch (error) {
                    if (error.name === "AbortError") return;
                    console.error("Error loading students:", error);
                    studentTableBody.innerHTML = `
                                                        <tr>
                                                            <td colspan="5" class="px-4 py-6 text-center text-red-600">Something went wrong while loading students.</td>
                                                        </tr>
                                                    `;
                }
            }

            studentSearchInput.addEventListener("input", function () {
                clearTimeout(studentTimeout);
                currentSearch = this.value;
                studentTimeout = setTimeout(() => loadStudents(1, currentSearch), 300);
            });

            prevBtn.addEventListener("click", () => {
                if (currentPage > 1) loadStudents(currentPage - 1, currentSearch);
            });

            nextBtn.addEventListener("click", () => {
                loadStudents(currentPage + 1, currentSearch);
            });

            loadStudents(1, "");
        </script>
    @endpush
</x-layouts.app>
