
@props([
    'action',
    'label' => 'Delete',
])

<form method="POST" action="{{ $action }}" class="inline-block">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300 cursor-pointer"
        onclick="return confirm('Are you sure you want to delete this item?')"
    >
        {{ $label }}
    </button>
</form>
