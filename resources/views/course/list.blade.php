<x-layouts.app title="Courses">
    <div class="page-heading">
        <h1>Courses</h1>
        <a class="button" href="{{ route('courses.create') }}">Create Course</a>
    </div>

    <input
        type="text"
        id="course-search"
        placeholder="Search Courses"
    >

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-table-body">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="actions">
                        <a class="button button-secondary"
                           href="{{ route('courses.show', $course) }}">View</a>

                        <a class="button button-secondary"
                           href="{{ route('courses.edit', $course) }}">Edit</a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                            label="Delete"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.getElementById('course-search');
        const tableBody = document.getElementById('course-table-body');

        const searchUrl = @json(route('courses.search'));
        const showUrl = @json(route('courses.show', ['course' => '__COURSE_ID__']));
        const editUrl = @json(route('courses.edit', ['course' => '__COURSE_ID__']));
        const deleteUrl = @json(route('courses.destroy', ['course' => '__COURSE_ID__']));
        const csrfToken = @json(csrf_token());

        let searchTimeout;
        let controller = null;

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

        function renderCourses(courses) {
            if (courses.length === 0) {
                tableBody.innerHTML =
                    '<tr><td colspan="6">No courses found.</td></tr>';
                return;
            }

            tableBody.innerHTML = courses.map(course => {
                const id = encodeURIComponent(course.id);

                const showLink = showUrl.replace('__COURSE_ID__', id);
                const editLink = editUrl.replace('__COURSE_ID__', id);
                const deleteLink = deleteUrl.replace('__COURSE_ID__', id);

                return `
                    <tr>
                        <td>${escapeHtml(course.name)}</td>
                        <td>${escapeHtml(course.duration)}</td>
                        <td>${Number(course.fee).toFixed(2)}</td>
                        <td>${escapeHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>
                        <td class="actions">
                            <a class="button button-secondary"
                               href="${showLink}">View</a>

                            <a class="button button-secondary"
                               href="${editLink}">Edit</a>

                            <form method="POST"
                                  action="${deleteLink}"
                                  class="delete-form">

                                <input type="hidden"
                                       name="_token"
                                       value="${escapeHtml(csrfToken)}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button
                                    type="submit"
                                    class="button button-danger"
                                    onclick="return confirm('Are you sure you want to delete this item?')"
                                >Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        async function searchCourses() {
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const search = searchInput.value;

            try {
                const response = await fetch(
                    `${searchUrl}?search=${encodeURIComponent(search)}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to fetch courses.');
                }

                const courses = await response.json();

                if (!Array.isArray(courses)) {
                    throw new Error('Invalid response from server.');
                }

                renderCourses(courses);

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML =
                    '<tr><td colspan="6">Something went wrong. Please try again.</td></tr>';

                console.error('Course search error:', error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            if (controller) {
                controller.abort();
            }

            searchTimeout = setTimeout(searchCourses, 300);
        });
    </script>
</x-layouts.app>
