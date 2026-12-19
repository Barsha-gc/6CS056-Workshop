
<x-layouts.app title="Edit Student">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Student</h1>
        <p class="mt-1 text-sm text-gray-500">
            Update the student's personal information.
        </p>
    </div>

    <div class="max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('students.show', $student) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Update Student
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
