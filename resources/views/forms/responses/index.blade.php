<x-default-layout>
    <div class="container py-4">

        <!-- Back -->
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('forms.index') }}" class="btn btn-outline-secondary rounded-pill me-3 shadow-sm">
                ⬅️ Back
            </a>
        </div>

        <!-- Title -->
        <div class="mb-4">
            <h1 class="fw-bold text-dark">📊 Responses for: <span style="color:#00BFFF;">{{ $form->title }}</span></h1>
            <p class="text-muted">Here is the list of all user responses.</p>
        </div>

        <!-- Responses Table -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">👤 User</th>
                            <th class="px-3">📝 Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($responses as $r)
                        <tr>
                            <td class="fw-semibold px-3">
                                {{ optional($r->user)->name ?? 'Guest' }}
                            </td>
                            <td class="px-3">
                                @php
                                $answers = $r->answers ?? [];
                                $fields = $form->fields ?? [];
                                @endphp

                                @if(is_array($fields) && count($fields))
                                <div class="card border-0 shadow-sm rounded-3 mb-2">
                                    <div class="card-body p-2">
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                @foreach($fields as $f)
                                                @php $key = $f['name'] ?? null; @endphp
                                                <tr>
                                                    <th style="width:35%" class="fw-normal text-muted">
                                                        {{ $f['label'] ?? ($key ?? '-') }}
                                                    </th>
                                                    <td>
                                                        {{ isset($key) ? (array_key_exists($key, $answers) ? $answers[$key] : '-') : '-' }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @else
                                <!-- fallback raw key/values -->
                                <div class="card border-0 shadow-sm rounded-3 mb-2">
                                    <div class="card-body p-2">
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                @foreach($answers as $k => $v)
                                                <tr>
                                                    <th style="width:35%" class="fw-normal text-muted">{{ $k }}</th>
                                                    <td>{{ $v }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">
                                🚀 No responses yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Cursor Pagination Controls -->
        <div class="d-flex justify-content-between">
            @if($responses->previousPageUrl())
            <a href="{{ $responses->previousPageUrl() }}" class="btn btn-outline-primary rounded-pill shadow-sm">
                ⬅️ Previous
            </a>
            @else
            <span></span>
            @endif

            @if($responses->nextPageUrl())
            <a href="{{ $responses->nextPageUrl() }}" class="btn btn-outline-primary rounded-pill shadow-sm">
                Next ➡️
            </a>
            @endif
        </div>

    </div>
</x-default-layout>