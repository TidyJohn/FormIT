<x-default-layout>
    <div class="min-vh-100 py-5 bg-light">
        <div class="container">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <h1 class="fw-bold text-dark mb-3 mb-md-0">
                    📋 Forms List
                </h1>
                <a href="{{ route('forms.create') }}" class="btn btn-lg btn-sky px-4 shadow-sm">
                    ➕ Create Form
                </a>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color:#00BFFF;" class="text-white">
                            <tr>
                                <th class="px-4 py-3">📌 Title</th>
                                <th class="px-4 py-3">📊 Responses</th>
                                <th class="px-4 py-3 text-center">⚡ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($forms as $form)
                            <tr>
                                <td class="px-4 py-3">
                                    <span class="fw-semibold">{{ $form->title }}</span>
                                    @if($form->finalized)
                                    <span class="badge rounded-pill bg-success ms-2">Finalized</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 fw-bold text-sky">
                                    {{ $form->responses_count }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($form->finalized)
                                    <a href="{{ route('forms.answer', $form) }}" class="btn btn-sm btn-success rounded-pill shadow-sm me-1">Answer</a>
                                    @endif

                                    @if(auth()->check() && auth()->id() === $form->user_id)
                                    @if(!$form->finalized)
                                    <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm btn-warning rounded-pill shadow-sm me-1">Edit</a>
                                    <form method="POST" action="{{ route('forms.finalize', $form) }}" style="display:inline" class="finalize-form">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-sky rounded-pill shadow-sm me-1">Finalize</button>
                                    </form>
                                    @endif
                                    <a href="{{ route('forms.responses', $form) }}" class="btn btn-sm btn-info text-white rounded-pill shadow-sm me-1">View Responses</a>
                                    <form method="POST" action="{{ route('forms.destroy', $form) }}" style="display:inline" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill shadow-sm">Delete</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    🚀 No forms created yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cursor Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                @if ($forms->previousPageUrl())
                <a href="{{ $forms->previousPageUrl() }}" class="btn btn-outline-secondary rounded-pill px-4">
                    ⬅ Previous
                </a>
                @else
                <div></div>
                @endif

                @if ($forms->nextPageUrl())
                <a href="{{ $forms->nextPageUrl() }}" class="btn btn-sky rounded-pill px-4">
                    Next ➡
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Delete Confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This form will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#00BFFF',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Finalize Confirmation
        document.querySelectorAll('.finalize-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Finalize this form?',
                    text: "Once finalized, it can no longer be edited!",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#00BFFF',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, finalize it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    <!-- Extra Styling -->
    <style>
        .btn-sky {
            background-color: #00BFFF;
            color: white !important;
            border-radius: 9999px;
            transition: 0.3s;
        }

        .btn-sky:hover {
            background-color: #009acd;
            transform: translateY(-1px);
        }

        .text-sky {
            color: #00BFFF !important;
        }
    </style>
</x-default-layout>