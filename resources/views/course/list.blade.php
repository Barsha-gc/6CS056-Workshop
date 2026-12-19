
<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage and view all available courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
            + Create Course
        </a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 p-4 sm:p-5">
            <input
                type="text"
                id="course-search"
                placeholder="Search courses..."
                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Duration</th>
                        <th class="px-6 py-4 font-semibold">Fee</th>
                        <th class="px-6 py-4 font-semibold">Difficulty</th>
                        <th class="px-6 py-4 font-semibold">Active</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-table-body" class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-6 py-4">{{ $course->duration }}</td>
                            <td class="px-6 py-4">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="px-6 py-4">{{ $course->difficulty }}</td>
                            <td class="px-6 py-4">
                                @if ($course->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Yes</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="rounded-md bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">View</a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200">Edit</a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                        label="Delete"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                    '<tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">No courses found.</td></tr>';
                return;
            }

            tableBody.innerHTML = courses.map(course => {
                const id = encodeURIComponent(course.id);

                const showLink = showUrl.replace('__COURSE_ID__', id);
                const editLink = editUrl.replace('__COURSE_ID__', id);
                const deleteLink = deleteUrl.replace('__COURSE_ID__', id);

                return `
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                        <td class="px-6 py-4">${escapeHtml(course.duration)}</td>
                        <td class="px-6 py-4">${Number(course.fee).toFixed(2)}</td>
                        <td class="px-6 py-4">${escapeHtml(course.difficulty)}</td>
                        <td class="px-6 py-4">
                            ${course.is_active
                                ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Yes</span>'
                                : '<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">No</span>'}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a class="rounded-md bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100"
                                   href="${showLink}">View</a>

                                <a class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200"
                                   href="${editLink}">Edit</a>

                                <form method="POST" action="${deleteLink}">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit"
                                            class="rounded-md bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100"
                                            onclick="return confirm('Are you sure you want to delete this item?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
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
                    '<tr><td colspan="6" class="px-6 py-10 text-center text-red-600">Something went wrong. Please try again.</td></tr>';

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
