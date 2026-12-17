@props (["action", "item" => "record"])

<form
    action="{{ $action }}"
    method="POST"
    class="inline"
    data-confirm-delete
    data-item-type="{{ $item }}"
>
    @csrf
    @method ("DELETE")
    <button
        type="submit"
        class="inline-flex items-center justify-center px-3 py-1.5 bg-red-600 text-white text-xs sm:text-sm font-medium rounded-md cursor-pointer hover:bg-red-700 transition"
    >
        Delete
    </button>
</form>
