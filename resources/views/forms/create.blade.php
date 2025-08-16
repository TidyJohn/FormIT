<x-default-layout>
    <div class="min-vh-100 py-5 bg-light">
        <div class="container">
            <!-- Header -->
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('forms.index') }}" class="btn btn-outline-secondary rounded-pill me-3 shadow-sm">
                    ⬅️ Back
                </a>
                <h1 class="fw-bold text-dark mb-0">📝 Create Form / Questionnaire</h1>
            </div>

            <p class="text-muted mb-4">
                Fill in the title and description of the form, then add questions using the <strong>"Add Question"</strong> button.
                Each question can be of type Text, Textarea, Number, or Dropdown (Select).</p>

            <!-- Form -->
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <form method="POST" action="{{ route('forms.store') }}" id="form-builder-form">
                    @csrf

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">📌 Form Title</label>
                        <input name="title" class="form-control form-control-lg rounded-3" placeholder="Enter form title..." required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">📝 Description</label>
                        <textarea name="description" class="form-control rounded-3" placeholder="Add a description for the form..."></textarea>
                    </div>

                    <!-- Fields -->
                    <h4 class="fw-bold text-sky mt-4">Questions</h4>
                    <div id="fields-container" class="mb-3"></div>
                    <button type="button" id="add-field" class="btn btn-sky btn-sm rounded-pill mb-3 shadow-sm">
                        ➕ Add Question
                    </button>

                    <!-- Hidden JSON -->
                    <input type="hidden" name="fields" id="fields-input">

                    <!-- Save -->
                    <div class="mt-3">
                        <button id="submit-btn" class="btn btn-sky px-4 rounded-pill shadow-sm" disabled>Save</button>
                        <small id="form-validation-msg" class="text-danger ms-3"></small>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Custom Styling -->
    <style>
        .btn-sky {
            background-color: #00BFFF;
            color: #fff !important;
            border: none;
            transition: 0.2s ease-in-out;
        }

        .btn-sky:hover {
            background-color: #009acd;
            transform: translateY(-1px);
        }

        .text-sky {
            color: #00BFFF !important;
        }

        .field-card {
            border: 1px solid #e5e7eb;
            border-left: 6px solid #00BFFF;
            border-radius: 10px;
            padding: 15px;
            background: #fff;
            margin-bottom: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
    </style>

    @push('scripts')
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
                name: ''
            }) {
                const card = document.createElement('div');
                card.className = 'field-card';

                card.innerHTML = `
                    <div class="row align-items-center">
                        <div class="col-md-5 mb-2">
                            <input class="form-control field-label" placeholder="Question (e.g. Full Name)" value="${field.label || ''}">
                        </div>
                        <div class="col-md-5 mb-2">
                            <select class="form-select field-type">
                                <option value="text" ${field.type==='text'?'selected':''}>Text (single line)</option>
                                <option value="textarea" ${field.type==='textarea'?'selected':''}>Textarea</option>
                                <option value="number" ${field.type==='number'?'selected':''}>Number</option>
                                <option value="select" ${field.type==='select'?'selected':''}>Dropdown (Select)</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 text-end">
                            <input type="hidden" class="field-name" value="${field.name || ''}">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-field">❌</button>
                        </div>
                    </div>
                    <div class="select-options-container mt-3" style="display: ${field.type === 'select' ? 'block' : 'none'};">
                        <div class="form-check mb-2">
                            <input class="form-check-input multiple-choice-checkbox" type="checkbox" ${field.multiple ? 'checked' : ''}>
                            <label class="form-check-label">Allow multiple choices</label>
                        </div>
                        <label class="form-label">Answer Options:</label>
                        <div class="options-list">
                            ${(field.options || []).map((option, index) => `
                                <div class="input-group mb-2 option-item">
                                    <input type="text" class="form-control option-input" placeholder="Option ${index + 1}" value="${option}">
                                    <button class="btn btn-outline-danger remove-option" type="button">Remove</button>
                                </div>
                            `).join('')}
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary add-option">➕ Add Option</button>
                    </div>
                `;

                // remove field
                card.querySelector('.remove-field').addEventListener('click', () => {
                    card.remove();
                    updateHidden();
                });

                // label + key generation
                const labelInput = card.querySelector('.field-label');
                const nameHidden = card.querySelector('.field-name');

                function slugify(text) {
                    return text.toLowerCase().normalize('NFKD')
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
                        candidate = base + '_' + suffix++;
                    }
                    return candidate;
                }

                labelInput.addEventListener('input', () => {
                    const s = slugify(labelInput.value);
                    const unique = ensureUnique(s || null);
                    nameHidden.value = unique;
                    updateHidden();
                    validateForm();
                });

                // type change
                card.querySelector('.field-type').addEventListener('change', function() {
                    const optionsContainer = card.querySelector('.select-options-container');
                    optionsContainer.style.display = this.value === 'select' ? 'block' : 'none';
                    updateHidden();
                    validateForm();
                });

                // options
                const optionsList = card.querySelector('.options-list');
                const addOptionBtn = card.querySelector('.add-option');
                addOptionBtn.addEventListener('click', function() {
                    const optionItem = document.createElement('div');
                    optionItem.className = 'input-group mb-2 option-item';
                    optionItem.innerHTML = `
                        <input type="text" class="form-control option-input" placeholder="Option ${optionsList.children.length + 1}">
                        <button class="btn btn-outline-danger remove-option" type="button">Remove</button>
                    `;
                    optionItem.querySelector('.remove-option').addEventListener('click', () => {
                        optionItem.remove();
                        updateHidden();
                    });
                    optionItem.querySelector('.option-input').addEventListener('input', updateHidden);
                    optionsList.appendChild(optionItem);
                    updateHidden();
                });

                // checkbox + inputs
                card.querySelector('.multiple-choice-checkbox').addEventListener('change', updateHidden);
                card.querySelectorAll('.option-input').forEach(input => input.addEventListener('input', updateHidden));

                container.appendChild(card);
                updateHidden();
                validateForm();
            }

            function updateHidden() {
                const cards = container.querySelectorAll('.field-card');
                const fields = Array.from(cards).map(card => {
                    const type = card.querySelector('.field-type').value;
                    const field = {
                        label: card.querySelector('.field-label').value,
                        type: type,
                        name: card.querySelector('.field-name').value || ('field_' + Math.random().toString(36).slice(2, 8))
                    };
                    if (type === 'select') {
                        field.multiple = card.querySelector('.multiple-choice-checkbox').checked;
                        field.options = Array.from(card.querySelectorAll('.option-input')).map(i => i.value.trim()).filter(v => v);
                    }
                    return field;
                });
                fieldsInput.value = JSON.stringify(fields);
                validateForm();
            }

            addBtn.addEventListener('click', () => renderField());

            function validateForm() {
                const title = titleInput.value.trim();
                if (!title) {
                    submitBtn.disabled = true;
                    msgEl.textContent = 'Title is required.';
                    return;
                }
                const cards = container.querySelectorAll('.field-card');
                if (!cards.length) {
                    submitBtn.disabled = true;
                    msgEl.textContent = 'Add at least one question.';
                    return;
                }
                let ok = false,
                    anyEmpty = false;
                cards.forEach(c => {
                    const l = c.querySelector('.field-label').value.trim();
                    if (l) ok = true;
                    else anyEmpty = true;
                });
                if (!ok) {
                    submitBtn.disabled = true;
                    msgEl.textContent = 'At least one question must be filled in.';
                    return;
                }
                if (anyEmpty) {
                    submitBtn.disabled = true;
                    msgEl.textContent = 'Fill in or remove empty questions.';
                    return;
                }
                submitBtn.disabled = false;
                msgEl.textContent = '';
            }

            renderField();
            titleInput.addEventListener('input', validateForm);
        })();
    </script>
    @endpush
</x-default-layout>