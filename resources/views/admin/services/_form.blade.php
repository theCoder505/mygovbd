@php
    $isEdit = isset($service) && $service->exists;

    $initialFields = old('fields');
    if (!is_array($initialFields)) {
        if ($isEdit && $service->fields->count() > 0) {
            $initialFields = $service->fields->map(function ($field) {
                return [
                    'id' => $field->id,
                    'label' => $field->label,
                    'type' => $field->type,
                    'placeholder' => $field->placeholder,
                    'is_required' => $field->is_required ? 1 : 0,
                    'options' => $field->options ?? [],
                    'allowed_file_types' => $field->allowed_file_types ?? [],
                ];
            })->values()->toArray();
        } else {
            $initialFields = [
                [
                    'id' => '',
                    'label' => '',
                    'type' => 'text',
                    'placeholder' => '',
                    'is_required' => 1,
                    'options' => ['Option 1', 'Option 2'],
                    'allowed_file_types' => ['pdf'],
                ],
            ];
        }
    }
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label text-light">Service Name <span class="text-danger">*</span></label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $service->name ?? '') }}"
               placeholder="e.g. Birth Certificate Correction"
               required>
        @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label text-light">Short Tagline (shown in sidebar)</label>
        <input type="text"
               name="tagline"
               class="form-control @error('tagline') is-invalid @enderror"
               value="{{ old('tagline', $service->tagline ?? '') }}"
               placeholder="e.g. Fast online verification">
        @error('tagline')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label text-light">Service Price (TK) <span class="text-danger">*</span></label>
        <input type="number"
               step="0.01"
               min="0"
               name="price"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $service->price ?? '0.00') }}"
               required>
        <small class="text-muted">Deducted from user's wallet on form submission.</small>
        @error('price')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5 mb-3">
        <label class="form-label text-light">Service Icon (Image, max 5MB)</label>
        <input type="file"
               name="icon"
               id="serviceIconInput"
               class="form-control @error('icon') is-invalid @enderror"
               accept="image/jpeg,image/png,image/gif,image/webp">
        <small class="text-muted d-block mt-1">Shown in sidebar alongside service name & tagline (JPG, PNG, GIF, WEBP, max 5MB).</small>
        <div id="serviceIconError" class="text-danger small mt-1" style="display:none;"></div>
        @error('icon')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror

        <div id="serviceIconPreviewWrap" class="mt-2 d-flex align-items-center" style="{{ ($isEdit && $service->icon_path) ? '' : 'display:none !important;' }} gap: 12px;">
            <img id="serviceIconPreview"
                 src="{{ ($isEdit && $service->icon_path) ? asset('storage/' . $service->icon_path) : '' }}"
                 alt="Icon Preview"
                 style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2);">
            <div>
                <div id="serviceIconMeta" class="small text-light">
                    {{ ($isEdit && $service->icon_path) ? 'Current Icon' : '' }}
                </div>
                <button type="button" id="clearServiceIconBtn" class="btn btn-xs btn-outline-danger btn-sm mt-1">
                    Remove Selected
                </button>
            </div>
        </div>
        @if ($isEdit && $service->icon_path)
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_icon" value="1" id="removeIconCheck">
                <label class="form-check-label text-warning small" for="removeIconCheck">
                    Remove existing icon
                </label>
            </div>
        @endif
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label text-light d-block">Service Status</label>
        <div class="p-2 rounded border border-secondary d-flex align-items-center" style="min-height: 44px;">
            <div class="form-check mb-0">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       id="serviceIsActive"
                       {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label text-white" for="serviceIsActive">
                    Active (Visible to Users)
                </label>
            </div>
        </div>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label text-light">Service Description / Instructions (Optional)</label>
        <textarea name="description"
                  rows="2"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Optional instructions shown at the top of the user application form...">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr class="border-secondary my-4">

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
    <div>
        <h4 class="mb-0 text-white">Form Fields Builder (Google Form Style)</h4>
        <small class="text-muted">Add input fields, textareas, dropdowns, radio choices, checkboxes, image uploads, or restricted file uploads.</small>
    </div>
    <button type="button" class="btn btn-success" id="addFieldBtn">
        <i class="fa fa-plus mr-1"></i> Add Field
    </button>
</div>

@error('fields')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div id="fieldsBuilderContainer"></div>

<div class="mt-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-light">
        <i class="fa fa-arrow-left mr-1"></i> Back to Services
    </a>
    <div>
        <button type="button" class="btn btn-outline-success mr-2" id="addFieldBottomBtn">
            <i class="fa fa-plus mr-1"></i> Add Another Field
        </button>
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fa fa-save mr-1"></i> {{ $isEdit ? 'Update Service' : 'Create Service' }}
        </button>
    </div>
</div>

@section('javascript')
@parent
<script>
(function () {
    const fieldTypes = @json($fieldTypes);
    const fileTypeSpecs = @json($fileTypeSpecs);
    const initialFields = @json($initialFields);
    const serverErrors = @json($errors->getMessages());

    const container = document.getElementById('fieldsBuilderContainer');
    let fieldCounter = 0;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function isOptionType(type) {
        return ['select', 'radio', 'checkbox'].includes(type);
    }

    function createOptionRow(fieldIdx, value) {
        const div = document.createElement('div');
        div.className = 'input-group input-group-sm mb-2 option-row';
        div.innerHTML = `
            <input type="text"
                   name="fields[${fieldIdx}][options][]"
                   class="form-control"
                   placeholder="Option value (e.g. Male)"
                   value="${escapeHtml(value)}">
            <div class="input-group-append">
                <button type="button" class="btn btn-outline-danger remove-option-btn" title="Remove option">&times;</button>
            </div>
        `;
        div.querySelector('.remove-option-btn').addEventListener('click', function () {
            const parent = div.parentElement;
            if (parent.querySelectorAll('.option-row').length > 1) {
                div.remove();
            } else {
                div.querySelector('input').value = '';
            }
        });
        return div;
    }

    function buildFieldCard(data, errorIdx) {
        const idx = fieldCounter++;
        const type = data.type || 'text';
        const isReq = data.is_required === undefined ? true : Boolean(Number(data.is_required)) || data.is_required === true;

        const card = document.createElement('div');
        card.className = 'card mb-3 builder-field-card';
        card.style.cssText = 'border: 1px solid rgba(255,255,255,0.16); background: rgba(255,255,255,0.03);';

        let typeOptionsHtml = '';
        Object.entries(fieldTypes).forEach(([key, label]) => {
            typeOptionsHtml += `<option value="${key}" ${key === type ? 'selected' : ''}>${escapeHtml(label)}</option>`;
        });

        let fileCheckboxesHtml = '';
        const selectedFileTypes = Array.isArray(data.allowed_file_types) ? data.allowed_file_types : [];
        Object.entries(fileTypeSpecs).forEach(([key, spec]) => {
            const checked = selectedFileTypes.includes(key) ? 'checked' : '';
            fileCheckboxesHtml += `
                <div class="form-check form-check-inline mr-3 mb-1">
                    <input class="form-check-input"
                           type="checkbox"
                           id="ft_${idx}_${key}"
                           name="fields[${idx}][allowed_file_types][]"
                           value="${key}"
                           ${checked}>
                    <label class="form-check-label text-light" for="ft_${idx}_${key}">${escapeHtml(spec.label)}</label>
                </div>
            `;
        });

        const labelError = serverErrors[`fields.${errorIdx}.label`] ? serverErrors[`fields.${errorIdx}.label`][0] : '';
        const optionsError = serverErrors[`fields.${errorIdx}.options`] ? serverErrors[`fields.${errorIdx}.options`][0] : '';
        const fileTypesError = serverErrors[`fields.${errorIdx}.allowed_file_types`] ? serverErrors[`fields.${errorIdx}.allowed_file_types`][0] : '';

        card.innerHTML = `
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center py-2" style="background: rgba(0,0,0,0.22); border-bottom: 1px solid rgba(255,255,255,0.1);">
                <span class="font-weight-bold text-white field-order-title">Question / Field</span>
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-outline-light btn-sm move-up-btn" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-light btn-sm move-down-btn" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-info btn-sm duplicate-field-btn" title="Duplicate"><i class="fa fa-copy"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-danger btn-sm remove-field-btn" title="Remove"><i class="fa fa-trash"></i></button>
                </div>
            </div>
            <div class="card-body p-3">
                <input type="hidden" name="fields[${idx}][id]" value="${escapeHtml(data.id || '')}">
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <label class="form-label text-light small">Field Label / Question <span class="text-danger">*</span></label>
                        <input type="text"
                               name="fields[${idx}][label]"
                               class="form-control field-label-input ${labelError ? 'is-invalid' : ''}"
                               placeholder="e.g. Full Name, Gender, NID Photo..."
                               value="${escapeHtml(data.label || '')}"
                               required>
                        ${labelError ? `<div class="invalid-feedback d-block">${escapeHtml(labelError)}</div>` : ''}
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label text-light small">Input Type <span class="text-danger">*</span></label>
                        <select name="fields[${idx}][type]" class="form-control field-type-select">
                            ${typeOptionsHtml}
                        </select>
                    </div>
                    <div class="col-md-3 mb-2 d-flex align-items-end">
                        <div class="p-2 rounded border border-secondary w-100">
                            <div class="form-check mb-0">
                                <input type="hidden" name="fields[${idx}][is_required]" value="0">
                                <input class="form-check-input field-required-input"
                                       type="checkbox"
                                       id="req_${idx}"
                                       name="fields[${idx}][is_required]"
                                       value="1"
                                       ${isReq ? 'checked' : ''}>
                                <label class="form-check-label text-white" for="req_${idx}">Required</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="placeholder-section mt-2">
                    <label class="form-label text-muted small">Placeholder / Hint Text (Optional)</label>
                    <input type="text"
                           name="fields[${idx}][placeholder]"
                           class="form-control form-control-sm field-placeholder-input"
                           placeholder="Enter helper placeholder..."
                           value="${escapeHtml(data.placeholder || '')}">
                </div>

                <div class="options-section mt-3 p-3 rounded" style="background: rgba(89,105,255,0.08); border: 1px dashed rgba(89,105,255,0.35);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small font-weight-bold text-light">Options List</span>
                        <button type="button" class="btn btn-sm btn-outline-primary add-option-btn">
                            <i class="fa fa-plus mr-1"></i> Add Option
                        </button>
                    </div>
                    <div class="options-list"></div>
                    ${optionsError ? `<div class="text-danger small mt-1">${escapeHtml(optionsError)}</div>` : ''}
                </div>

                <div class="file-types-section mt-3 p-3 rounded" style="background: rgba(46,197,81,0.08); border: 1px dashed rgba(46,197,81,0.35);">
                    <div class="small font-weight-bold text-light mb-2">Allowed File Types (User can only upload checked types, max 5MB):</div>
                    <div>${fileCheckboxesHtml}</div>
                    ${fileTypesError ? `<div class="text-danger small mt-1">${escapeHtml(fileTypesError)}</div>` : ''}
                </div>

                <div class="image-info-section mt-3 p-2 rounded small text-info" style="background: rgba(23,162,184,0.1); border: 1px solid rgba(23,162,184,0.3);">
                    <i class="fa fa-image mr-1"></i> Users will see an instant image preview before uploading (JPG, PNG, GIF, WEBP, max 5MB).
                </div>
            </div>
        `;

        const optionsList = card.querySelector('.options-list');
        const initialOpts = Array.isArray(data.options) && data.options.length ? data.options : ['Option 1', 'Option 2'];
        initialOpts.forEach(opt => optionsList.appendChild(createOptionRow(idx, opt)));

        card.querySelector('.add-option-btn').addEventListener('click', () => {
            optionsList.appendChild(createOptionRow(idx, ''));
        });

        const typeSelect = card.querySelector('.field-type-select');
        function syncTypeVisibility() {
            const currentType = typeSelect.value;
            card.querySelector('.placeholder-section').style.display = ['text', 'number', 'textarea'].includes(currentType) ? '' : 'none';
            card.querySelector('.options-section').style.display = isOptionType(currentType) ? '' : 'none';
            card.querySelector('.file-types-section').style.display = currentType === 'file' ? '' : 'none';
            card.querySelector('.image-info-section').style.display = currentType === 'image' ? '' : 'none';
        }
        typeSelect.addEventListener('change', syncTypeVisibility);
        syncTypeVisibility();

        card.querySelector('.remove-field-btn').addEventListener('click', () => {
            if (container.querySelectorAll('.builder-field-card').length <= 1) {
                alert('A service must have at least one form field.');
                return;
            }
            card.remove();
            refreshFieldTitles();
        });

        card.querySelector('.move-up-btn').addEventListener('click', () => {
            const prev = card.previousElementSibling;
            if (prev) {
                container.insertBefore(card, prev);
                refreshFieldTitles();
            }
        });

        card.querySelector('.move-down-btn').addEventListener('click', () => {
            const next = card.nextElementSibling;
            if (next) {
                container.insertBefore(next, card);
                refreshFieldTitles();
            }
        });

        card.querySelector('.duplicate-field-btn').addEventListener('click', () => {
            const opts = Array.from(card.querySelectorAll('.options-list input')).map(i => i.value);
            const ftypes = Array.from(card.querySelectorAll('.file-types-section input:checked')).map(i => i.value);
            const cloneData = {
                id: '',
                label: card.querySelector('.field-label-input').value + ' (Copy)',
                type: typeSelect.value,
                placeholder: card.querySelector('.field-placeholder-input').value,
                is_required: card.querySelector('.field-required-input').checked ? 1 : 0,
                options: opts,
                allowed_file_types: ftypes,
            };
            const cloneCard = buildFieldCard(cloneData, -1);
            card.after(cloneCard);
            refreshFieldTitles();
        });

        return card;
    }

    function refreshFieldTitles() {
        const cards = container.querySelectorAll('.builder-field-card');
        cards.forEach((card, i) => {
            card.querySelector('.field-order-title').textContent = `Field #${i + 1}`;
        });
    }

    function addEmptyField() {
        const card = buildFieldCard({
            id: '',
            label: '',
            type: 'text',
            placeholder: '',
            is_required: 1,
            options: ['Option 1', 'Option 2'],
            allowed_file_types: ['pdf'],
        }, -1);
        container.appendChild(card);
        refreshFieldTitles();
    }

    initialFields.forEach((f, idx) => {
        container.appendChild(buildFieldCard(f, idx));
    });
    refreshFieldTitles();

    document.getElementById('addFieldBtn').addEventListener('click', addEmptyField);
    document.getElementById('addFieldBottomBtn').addEventListener('click', addEmptyField);

    // Service Icon live preview + 5MB client-side validation
    const iconInput = document.getElementById('serviceIconInput');
    const previewWrap = document.getElementById('serviceIconPreviewWrap');
    const previewImg = document.getElementById('serviceIconPreview');
    const iconMeta = document.getElementById('serviceIconMeta');
    const iconError = document.getElementById('serviceIconError');
    const clearIconBtn = document.getElementById('clearServiceIconBtn');

    if (iconInput) {
        iconInput.addEventListener('change', function () {
            iconError.style.display = 'none';
            iconError.textContent = '';

            const file = this.files && this.files[0];
            if (!file) {
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                iconError.textContent = 'Service icon must not exceed 5MB.';
                iconError.style.display = 'block';
                this.value = '';
                return;
            }

            if (!file.type.startsWith('image/')) {
                iconError.textContent = 'Please select a valid image file (JPG, PNG, GIF, WEBP).';
                iconError.style.display = 'block';
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                iconMeta.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                previewWrap.style.removeProperty('display');
            };
            reader.readAsDataURL(file);
        });
    }

    if (clearIconBtn) {
        clearIconBtn.addEventListener('click', function () {
            if (iconInput) iconInput.value = '';
            previewImg.src = '';
            previewWrap.setAttribute('style', 'display:none !important; gap: 12px;');
        });
    }
})();
</script>
@endsection
