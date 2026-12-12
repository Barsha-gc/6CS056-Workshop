
<x-layouts.app title="Students">
    <div class="page-heading">
        <h1>Students</h1>
        <a class="button" href="{{ route('students.create') }}">Create Student</a>
    </div>

    <!-- Student Search -->
    <input
        type="text"
        id="student-search"
        placeholder="Search Students"
    >

    <!-- Student Table -->
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <!-- Student records will be loaded using JavaScript -->
        </tbody>
    </table>

    <!-- Pagination Controls -->
    <div class="pagination">
        <button
            type="button"
            id="student-previous"
            class="button button-secondary"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1 of 1</span>

        <button
            type="button"
            id="student-next"
            class="button button-secondary"
            disabled
        >
            Next
        </button>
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

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML =
                    '<tr><td colspan="4">Something went wrong. Please try again.</td></tr>';

                console.error('Student loading error:', error);
            }
        }

        // Display students in the table
        function renderStudents(students) {
            if (students.length === 0) {
                tableBody.innerHTML =
                    '<tr><td colspan="4">No students found.</td></tr>';
                return;
            }

            tableBody.innerHTML = students.map(student => {
                const id = encodeURIComponent(student.id);

                const showLink = showUrl.replace('__STUDENT_ID__', id);
                const editLink = editUrl.replace('__STUDENT_ID__', id);

                return `
                    <tr>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td class="actions">
                            <a class="button button-secondary"
                               href="${showLink}">View</a>

                            <a class="button button-secondary"
                               href="${editLink}">Edit</a>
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
