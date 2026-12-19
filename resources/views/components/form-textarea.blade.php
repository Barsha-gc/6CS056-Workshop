
@props([
    'name',
    'label',
    'value' => null,
    'rows' => 4,
])

<div class="mb-5">
    <label for="{{ $name }}"
           class="mb-2 block text-sm font-semibold text-gray-700">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 @error($name) border-red-500 focus:border-red-500 focus:ring-red-100 @enderror"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
