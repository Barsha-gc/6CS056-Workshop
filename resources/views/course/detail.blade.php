
<x-layouts.app :title="$student->name">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            {{ $student->name }}
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            View detailed information about this student.
        </p>
    </div>

    <div class="max-w-4xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">
                Student Information
            </h2>
        </div>

        <dl class="divide-y divide-gray-200">
            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <dt class="text-sm font-semibold text-gray-600">Email</dt>
                <dd class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->email }}
                </dd>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <dt class="text-sm font-semibold text-gray-600">Phone</dt>
                <dd class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->phone }}
                </dd>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <dt class="text-sm font-semibold text-gray-600">Address</dt>
                <dd class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->address ?: 'Not provided' }}
                </dd>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <dt class="text-sm font-semibold text-gray-600">Date of birth</dt>
                <dd class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->date_of_birth?->format('Y-m-d') ?: 'Not provided' }}
                </dd>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <dt class="text-sm font-semibold text-gray-600">Age</dt>
                <dd class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->age ?? 'Not available' }}
                </dd>
            </div>
        </dl>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-6 py-5 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                Back to Students
            </a>

            <x-delete-form
                :action="route('students.destroy', $student)"
                label="Delete Student"
            />
        </div>
    </div>
</x-layouts.app>
