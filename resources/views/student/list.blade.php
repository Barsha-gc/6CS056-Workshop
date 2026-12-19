
<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage and view all registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            + Create Student
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <!-- Search -->
        <div class="border-b border-gray-200 p-4 sm:p-5">
            <input
                type="text"
                id="student-search"
                placeholder="Search students by name, email or phone..."
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Phone</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-100 text-gray-700">
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <span id="student-page" class="text-sm font-medium text-gray-600">
                Page 1 of 1
            </span>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    id="student-previous"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
                    disabled
                >
                    Previous
                </button>

                <button
                    type="button"
                    id="student-next"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40"
                    disabled
                >
                    Next
                </button>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const previousButton = document.getElementById('student-previous');
        const nextButton = document.getElementById('student-next');
        const pageLabel = document.getElementById('student-page');

        const dataUrl = @json(route('students.data'));
        const showUrl = @json(route('students.show', ['student' => '__STUDENT_ID__']));
        const editUrl = @json(route('students.edit', ['student' => '__STUDENT_ID__']));

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        // Load students from the server
        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = searchInput.value;
            const url = `${dataUrl}?search=${encodeURIComponent(search)}&page=${page}`;

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Unable to fetch students.');
                }

                const data = await response.json();

                if (!Array.isArray(data.students)) {
                    throw new Error('Invalid response from server.');
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data.students);
                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML =
                    '<tr><td colspan="4" class="px-6 py-10 text-center text-red-600">Something went wrong. Please try again.</td></tr>';

                console.error('Student loading error:', error);
            }
        }

        // Display students in the table
        function renderStudents(students) {
            if (students.length === 0) {
                tableBody.innerHTML =
                    '<tr><td colspan="4" class="px-6 py-10 text-center text-gray-500">No students found.</td></tr>';
                return;
            }

            tableBody.innerHTML = students.map(student => {
                const id = encodeURIComponent(student.id);

                const showLink = showUrl.replace('__STUDENT_ID__', id);
                const editLink = editUrl.replace('__STUDENT_ID__', id);

                return `
                    <tr class="transition hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a class="rounded-md bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                   href="${showLink}">
                                    View
                                </a>

                                <a class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-200"
                                   href="${editLink}">
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load the next page
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Load the previous page
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Search students with debounce
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            if (studentController) {
                studentController.abort();
            }

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        // Load the first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
</x-layouts.app>
