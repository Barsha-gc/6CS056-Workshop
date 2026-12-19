@props([
    'course' => null,
])

<x-form-input
    name="name"
    label="Name"
    :value="$course?->name"
    required
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course?->description"
    :rows="5"
/>

<x-form-input
    name="duration"
    label="Duration (days)"
    type="number"
    :value="$course?->duration"
    required
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    :value="$course?->fee"
    required
/>

<div class="mb-5">
    <label for="difficulty"
           class="mb-2 block text-sm font-semibold text-gray-700">
        Difficulty
        <span class="text-red-500">*</span>
    </label>

    <select
        id="difficulty"
        name="difficulty"
        required
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200 @error('difficulty') border-red-500 @enderror"
    >
        <option value="">Select difficulty</option>

        @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
            <option
                value="{{ $difficulty }}"
                @selected(old('difficulty', $course?->difficulty) === $difficulty)
            >
                {{ $difficulty }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-5">
    <input type="hidden" name="is_active" value="0">

    <label class="inline-flex items-center gap-3 cursor-pointer">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-200"
            @checked(old('is_active', $course?->is_active ?? true))
        >

        <span class="text-sm font-semibold text-gray-700">
            Active
        </span>
    </label>

    @error('is_active')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>