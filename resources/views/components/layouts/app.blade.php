@props (["title" => "Home"])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title }} | Training Institute</title>
    @vite (["resources/css/app.css", "resources/js/app.js"])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900 antialiased">
    <x-navbar />

    <main
        class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8"
    >
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />

    <!-- Delete Confirmation Modal -->
    <div
        id="delete-modal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-modal-title"
    >
        <div
            class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow-lg p-6"
        >
            <h2
                id="delete-modal-title"
                class="text-lg font-semibold text-gray-900"
            >
                Confirm Deletion
            </h2>
            <p id="delete-modal-message" class="mt-2 text-sm text-gray-600">Are you sure you want to delete this record?</p>

            <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                <button
                    type="button"
                    id="delete-modal-cancel"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white text-gray-700 text-sm font-medium border border-gray-300 rounded-md cursor-pointer hover:bg-gray-50 transition"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    id="delete-modal-confirm"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-red-600 text-white text-sm font-medium rounded-md cursor-pointer hover:bg-red-700 transition"
                >
                    Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById("delete-modal");
            const messageEl = document.getElementById("delete-modal-message");
            const cancelBtn = document.getElementById("delete-modal-cancel");
            const confirmBtn = document.getElementById("delete-modal-confirm");
            let pendingForm = null;

            function closeModal() {
                modal.classList.add("hidden");
                pendingForm = null;
            }

            document.addEventListener("submit", function (e) {
                const form = e.target;
                if (form.matches("form[data-confirm-delete]")) {
                    e.preventDefault();
                    pendingForm = form;
                    const itemType =
                        form.getAttribute("data-item-type") || "record";
                    messageEl.textContent = `Are you sure you want to delete this ${itemType}?`;
                    modal.classList.remove("hidden");
                }
            });

            cancelBtn.addEventListener("click", closeModal);

            modal.addEventListener("click", function (e) {
                if (e.target === modal) closeModal();
            });

            document.addEventListener("keydown", function (e) {
                if (e.key === "Escape" && !modal.classList.contains("hidden")) {
                    closeModal();
                }
            });

            confirmBtn.addEventListener("click", function () {
                if (pendingForm) {
                    const formToSubmit = pendingForm;
                    closeModal();
                    formToSubmit.submit();
                }
            });
        })();
    </script>

    @stack ("scripts")
</body>
</html>
