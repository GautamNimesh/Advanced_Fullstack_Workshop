@if (session("success"))
    <div
        role="alert"
        class="mb-6 p-4 rounded-lg border border-green-200 bg-green-50 text-green-800 text-sm font-medium"
    >
        {{
            session(
                "success",
            )
        }}
    </div>
@endif
