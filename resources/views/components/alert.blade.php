
@if (session('success'))
    <div
        class="mb-6 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
        role="alert"
    >
        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-green-100 text-green-700">
            ✓
        </span>

        <p>{{ session('success') }}</p>
    </div>
@endif
