<x-default-layout>
    <div class="container py-4">
        <!-- Back button -->
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('forms.index') }}" class="btn btn-outline-secondary rounded-pill me-3 shadow-sm">
                ⬅️ Back
            </a>
        </div>

        <!-- Title -->
        <div class="mb-4">
            <h1 class="fw-bold text-dark">✏️ Edit Form / Questionnaire</h1>
            <p class="text-muted">
                Change the title, description, or questions.<br>
            </p>
        </div>

        <!-- Form -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <form method="POST" action="{{ route('forms.update', $form) }}" id="form-builder-form">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Form Title</label>
                        <input name="title" value="{{ old('title', $form->title) }}" class="form-control rounded-pill" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description', $form->description) }}</textarea>
                    </div>

                    <!-- Questions Section -->
                    <h4 class="fw-bold text-dark mb-2">📝 Questions</h4>

                    <div id="fields-container" class="mb-3"></div>

                    <button type="button" id="add-field" class="btn btn-sm btn-outline-primary rounded-pill px-3 mb-4">
                        ➕ Add Question
                    </button>

                    <!-- Hidden input for JSON -->
                    <input type="hidden" name="fields" id="fields-input" value='{{ json_encode(old('fields', $form->fields ?? [])) }}'>

                    <!-- Submit -->
                    <div class="d-flex align-items-center">
                        <button id="submit-btn" class="btn btn-primary rounded-pill px-4" style="background:#00BFFF; border:none;">
                            💾 Save
                        </button>
                        <small id="form-validation-msg" class="text-danger ms-3"></small>
                    </div>
                </form>
            </div>
        </div>
        </form>

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            (function() {
                const container = document.getElementById('fields-container');
                const addBtn = document.getElementById('add-field');
                const fieldsInput = document.getElementById('fields-input');
                const titleInput = document.querySelector('input[name="title"]');
                const submitBtn = document.getElementById('submit-btn');
                const msgEl = document.getElementById('form-validation-msg');

                function renderField(field = {
                    label: '',
                    type: 'text',
                    name: '',
                    multiple: false,
                    options: []
                }) {
                    const idx = Date.now() + Math.random();
                    const card = document.createElement('div');
                    card.className = 'card p-3 mb-2';
                    card.innerHTML = `
    <div class="row">
        <div class="col-md-5 mb-2">
            <label class="form-label small">Question</label>
            <input class="form-control field-label" placeholder="Question (e.g. Full Name)" value="${field.label || ''}">
        </div>
        <div class="col-md-5 mb-2">
            <label class="form-label small">Input Type</label>
            <select class="form-control field-type">
                <option value="text" ${field.type==='text'?'selected':''}>Text (single line)</option>
                <option value="textarea" ${field.type==='textarea'?'selected':''}>Textarea (multiple lines)</option>
                <option value="number" ${field.type==='number'?'selected':''}>Number</option>
                <option value="select" ${field.type==='select'?'selected':''}>Multiple Choice</option>
            </select>
        </div>
        <div class="col-md-2 mb-2 d-flex align-items-end">
            <button type="button" class="btn btn-danger btn-sm remove-field w-100">Delete</button>
        </div>

        <!-- Hidden input for the field key -->
        <input type="hidden" class="field-name" value="${field.name || ''}">
        
        <!-- Multiple Choice Options Section -->
        <div class="col-12 options-section" style="display: ${field.type === 'select' ? 'block' : 'none'};">
            <div class="border-top pt-3 mt-2">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label small">Answer Options</label>
                        <div class="options-container"></div>
                        <button type="button" class="btn btn-sm btn-outline-secondary add-option mt-2">Add Option</button>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Settings</label>
                        <div class="form-check">
                            <input class="form-check-input field-multiple" type="checkbox" ${field.multiple ? 'checked' : ''}>
                            <label class="form-check-label small">
                                Allow multiple selections
                            </label>
                        </div>
                        <small class="text-muted d-block mt-1">If checked, respondents can choose more than one answer.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
`;

                    // Event handlers
                    card.querySelector('.remove-field').addEventListener('click', function() {
                        Swal.fire({
                            title: 'Delete Question?',
                            text: "This question will be permanently removed!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, Delete!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                card.remove();
                                updateHidden();
                                Swal.fire(
                                    'Deleted!',
                                    'The question has been removed.',
                                    'success'
                                );
                            }
                        });
                    });

                    const labelInput = card.querySelector('.field-label');
                    const typeSelect = card.querySelector('.field-type');
                    const nameHidden = card.querySelector('.field-name');
                    const namePreview = card.querySelector('.field-name-preview');
                    const optionsSection = card.querySelector('.options-section');
                    const optionsContainer = card.querySelector('.options-container');
                    const addOptionBtn = card.querySelector('.add-option');
                    const multipleCheckbox = card.querySelector('.field-multiple');

                    function slugify(text) {
                        return text.toString().toLowerCase()
                            .normalize('NFKD')
                            .replace(/[^a-z0-9\s-_]/g, '')
                            .trim()
                            .replace(/\s+/g, '_')
                            .replace(/_+/g, '_');
                    }

                    function ensureUnique(base) {
                        const existing = Array.from(container.querySelectorAll('.field-name')).map(i => i.value).filter(Boolean);
                        let candidate = base || ('field_' + Math.random().toString(36).slice(2, 8));
                        let suffix = 1;
                        while (existing.includes(candidate)) {
                            candidate = base + '_' + suffix;
                            suffix++;
                        }
                        return candidate;
                    }

                    function renderOption(optionValue = '') {
                        const optionDiv = document.createElement('div');
                        optionDiv.className = 'input-group mb-2';
                        optionDiv.innerHTML = `
                            <input type="text" class="form-control option-input" placeholder="Answer option" value="${optionValue}">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-option">Delete</button>
                        `;

                        optionDiv.querySelector('.remove-option').addEventListener('click', function() {
                            optionDiv.remove();
                            updateHidden();
                        });

                        optionDiv.querySelector('.option-input').addEventListener('input', updateHidden);

                        optionsContainer.appendChild(optionDiv);
                        updateHidden();
                    }

                    labelInput.addEventListener('input', function() {
                        const s = slugify(labelInput.value);
                        const unique = ensureUnique(s || null);
                        nameHidden.value = unique;
                        if (namePreview) namePreview.textContent = unique;
                        updateHidden();
                    });

                    typeSelect.addEventListener('change', function() {
                        const isSelect = typeSelect.value === 'select';
                        optionsSection.style.display = isSelect ? 'block' : 'none';

                        // Add default options if switching to select and no options exist
                        if (isSelect && optionsContainer.children.length === 0) {
                            renderOption('Yes');
                            renderOption('No');
                        }

                        updateHidden();
                    });

                    addOptionBtn.addEventListener('click', function() {
                        renderOption();
                    });

                    multipleCheckbox.addEventListener('change', updateHidden);

                    // Load existing options
                    if (field.options && Array.isArray(field.options)) {
                        field.options.forEach(option => renderOption(option));
                    } else if (field.type === 'select') {
                        // Add default options for new select fields
                        renderOption('Yes');
                        renderOption('No');
                    }

                    container.appendChild(card);
                    updateHidden();
                }

                function updateHidden() {
                    const cards = container.querySelectorAll('.card');
                    const fields = Array.from(cards).map(card => {
                        const fieldData = {
                            label: card.querySelector('.field-label').value,
                            type: card.querySelector('.field-type').value,
                            name: card.querySelector('.field-name').value || ('field_' + Math.random().toString(36).slice(2, 8))
                        };

                        // Add select-specific properties
                        if (fieldData.type === 'select') {
                            const optionInputs = card.querySelectorAll('.option-input');
                            fieldData.options = Array.from(optionInputs).map(input => input.value).filter(val => val.trim());
                            fieldData.multiple = card.querySelector('.field-multiple').checked;
                        }

                        return fieldData;
                    });
                    fieldsInput.value = JSON.stringify(fields);
                }

                addBtn.addEventListener('click', function() {
                    renderField();
                });

                // preload existing fields from hidden input
                try {
                    const existing = JSON.parse(fieldsInput.value || '[]');
                    if (Array.isArray(existing) && existing.length) {
                        existing.forEach(f => renderField(f));
                    } else {
                        renderField();
                    }
                } catch (e) {
                    renderField();
                }

                // validation messages only (do not disable submit)
                function validateForm() {
                    const title = titleInput.value.trim();
                    if (!title) {
                        msgEl.textContent = 'Form title is required.';
                        return;
                    }
                    const cards = container.querySelectorAll('.card');
                    if (cards.length === 0) {
                        msgEl.textContent = 'Add at least one question.';
                        return;
                    }
                    let ok = false;
                    let anyEmpty = false;
                    let selectError = false;

                    cards.forEach(c => {
                        const label = c.querySelector('.field-label').value.trim();
                        const type = c.querySelector('.field-type').value;

                        if (label.length) ok = true;
                        else anyEmpty = true;

                        // Validate select fields have options
                        if (type === 'select') {
                            const optionInputs = c.querySelectorAll('.option-input');
                            const validOptions = Array.from(optionInputs).map(input => input.value.trim()).filter(val => val);
                            if (validOptions.length < 2) {
                                selectError = true;
                            }
                        }
                    });

                    if (!ok) {
                        msgEl.textContent = 'At least one question must have a label.';
                        return;
                    }
                    if (anyEmpty) {
                        msgEl.textContent = 'Fill or delete all empty fields before saving.';
                        return;
                    }
                    if (selectError) {
                        msgEl.textContent = 'Multiple choice must have at least 2 options.';
                        return;
                    }
                    msgEl.textContent = '';
                }

                titleInput.addEventListener('input', validateForm);

                // Add validation when fields change
                container.addEventListener('input', validateForm);
                container.addEventListener('change', validateForm);
            })();
        </script>
        @endpush
    </div>
</x-default-layout>