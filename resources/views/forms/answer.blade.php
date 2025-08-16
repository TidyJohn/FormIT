<x-default-layout>
    <div class="container py-4">
        <!-- Header -->
        <div class="mb-4 text-center">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('forms.index') }}" class="btn btn-outline-secondary rounded-pill me-3 shadow-sm">
                    ⬅️ Back
                </a>
            </div>
            <h1 class="fw-bold text-primary mb-2">{{ $form->title }}</h1>
            <p class="text-muted mb-0">{{ $form->description }}</p>
        </div>


        @if(!empty($hasAnswered))
        <!-- Already Answered -->
        <div class="alert alert-info shadow-sm rounded-3">
            ✅ You have already filled out this form. Thank you.
        </div>

        @if(!empty($existingResponse))
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light fw-semibold">📋 Your Answers</div>
            <div class="card-body p-3">
                <table class="table table-hover table-sm align-middle mb-0">
                    <tbody>
                        @php
                        $answers = $existingResponse->answers ?? [];
                        $fields = $form->fields ?? [];
                        $labelMap = [];
                        $fieldTypeMap = [];
                        if(is_array($fields)){
                        foreach($fields as $f){
                        if(!empty($f['name'])){
                        $labelMap[$f['name']] = $f['label'] ?? $f['name'];
                        $fieldTypeMap[$f['name']] = $f;
                        }
                        }
                        }
                        @endphp

                        @if(count($labelMap))
                        @foreach($labelMap as $name => $label)
                        <tr>
                            <th class="text-muted" style="width:30%">{{ $label }}</th>
                            <td>
                                @php
                                $answer = array_key_exists($name, $answers) ? $answers[$name] : '-';
                                $fieldInfo = $fieldTypeMap[$name] ?? [];
                                @endphp

                                @if(($fieldInfo['type'] ?? '') === 'select')
                                @if(is_array($answer))
                                @if(count($answer) > 0)
                                @foreach($answer as $selectedOption)
                                <span class="badge bg-primary rounded-pill">{{ $selectedOption }}</span>
                                @endforeach
                                @else
                                <em class="text-muted">No options selected</em>
                                @endif
                                @else
                                @if($answer && $answer !== '-')
                                <span class="badge bg-primary rounded-pill">{{ $answer }}</span>
                                @else
                                <em class="text-muted">Not answered</em>
                                @endif
                                @endif
                                @else
                                {{ $answer }}
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @endif

                        {{-- Extra Answers --}}
                        @foreach($answers as $k => $v)
                        @if(!array_key_exists($k, $labelMap))
                        <tr>
                            <th class="text-muted" style="width:30%">{{ $k }}</th>
                            <td>
                                @if(is_array($v))
                                @foreach($v as $item)
                                <span class="badge bg-secondary rounded-pill">{{ $item }}</span>
                                @endforeach
                                @else
                                {{ $v }}
                                @endif
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
        @else
        <!-- Form -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('forms.submitAnswer', $form) }}">
                    @csrf

                    @foreach($form->fields ?? [] as $field)
                    @php $name = $field['name'] ?? uniqid('f_'); @endphp
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            {{ $field['label'] ?? 'Field' }}
                            @if(($field['type'] ?? '') === 'select' && ($field['multiple'] ?? false))
                            <small class="text-muted">(You may select more than one)</small>
                            @endif
                        </label>

                        @if(($field['type'] ?? 'text') === 'textarea')
                        <textarea name="answers[{{ $name }}]" class="form-control" rows="3" placeholder="✍️ Write your answer here..."></textarea>

                        @elseif(($field['type'] ?? 'text') === 'number')
                        <input name="answers[{{ $name }}]" class="form-control" type="number" placeholder="🔢 Enter a number" />

                        @elseif(($field['type'] ?? 'text') === 'select')
                        @php
                        $options = $field['options'] ?? [];
                        $isMultiple = $field['multiple'] ?? false;
                        @endphp

                        @if($isMultiple)
                        <!-- Checkbox Group -->
                        <div class="p-3 border rounded-3 bg-light">
                            @forelse($options as $option)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox"
                                    name="answers[{{ $name }}][]"
                                    value="{{ $option }}"
                                    id="{{ $name }}_{{ $loop->index }}">
                                <label class="form-check-label" for="{{ $name }}_{{ $loop->index }}">
                                    {{ $option }}
                                </label>
                            </div>
                            @empty
                            <p class="text-muted">No options available</p>
                            @endforelse
                        </div>
                        @else
                        <!-- Radio Group -->
                        <div class="p-3 border rounded-3 bg-light">
                            @forelse($options as $option)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio"
                                    name="answers[{{ $name }}]"
                                    value="{{ $option }}"
                                    id="{{ $name }}_{{ $loop->index }}">
                                <label class="form-check-label" for="{{ $name }}_{{ $loop->index }}">
                                    {{ $option }}
                                </label>
                            </div>
                            @empty
                            <p class="text-muted">No options available</p>
                            @endforelse
                        </div>
                        @endif
                        @else
                        <!-- Default Text -->
                        <input name="answers[{{ $name }}]" class="form-control" placeholder="✍️ Write your answer" />
                        @endif
                    </div>
                    @endforeach

                    @if(count($form->fields ?? []) > 0)
                    <button class="btn btn-primary w-100 fw-semibold">🚀 Submit Answer</button>
                    @else
                    <div class="alert alert-warning">⚠️ This form does not have any questions yet.</div>
                    @endif
                </form>
            </div>
        </div>
        @endif
    </div>
</x-default-layout>