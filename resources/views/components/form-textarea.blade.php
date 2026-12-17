@props (["name", "label", "value" => "", "rows" => 4,])

<div class="mb-4">
    <label
        for="{{ $name }}"
        class="block text-sm font-medium text-gray-700 mb-1"
    >
        {{ $label }}
    </label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{
            $attributes->merge([
                "class" =>
                    "block w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500",
            ])
        }}
        >{{
            old(
                $name,
                $value,
            )
        }}</textarea
    >
    @error ($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
