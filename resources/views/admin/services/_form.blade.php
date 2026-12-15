@php
    $isEdit = isset($service) && $service->exists;

    $oldFields = old('fields');
    if (is_array($oldFields)) {
        $initialFields = collect($oldFields)->map(function ($field, $key) {
            return [
                'error_key' => $key,
                'id' => $field['id'] ?? '',
                'label' => $field['label'] ?? '',
                'type' => $field['type'] ?? 'text',
                'placeholder' => $field['placeholder'] ?? '',
                'is_required' => ! empty($field['is_required']) ? 1 : 0,
                'options' => is_array($field['options'] ?? null) ? array_values($field['options']) : [],
                'allowed_file_types' => is_array($field['allowed_file_types'] ?? null) ? array_values($field['allowed_file_types']) : [],
            ];
        })->values()->toArray();
    } elseif ($isEdit && $service->fields->count() > 0) {
        $initialFields = $service->fields->values()->map(function ($field, $idx) {
            return [
                'error_key' => $idx,
                'id' => $field->id,
                'label' => $field->label,
                'type' => $field->type,
                'placeholder' => $field->placeholder ?? '',
                'is_required' => $field->is_required ? 1 : 0,
                'options' => is_array($field->options) ? array_values($field->options) : [],
                'allowed_file_types' => is_array($field->allowed_file_types) ? array_values($field->allowed_file_types) : [],
            ];
        })->toArray();
    } else {
        $initialFields = [
            [
                'error_key' => 0,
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
@endphp

<input type="hidden" name="return_to" value="{{ old('return_to', request('return_to')) }}">

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label text-dark">Service Group</label>
        <select name="service_group_id"
                id="serviceGroupSelect"
                class="form-control @error('service_group_id') is-invalid @enderror">
            <option value="">-- No Group (Ungrouped) --</option>
            @foreach ($serviceGroups ?? [] as $group)
                <option value="{{ $group->id }}"
                    @selected((string) old('service_group_id', $service->service_group_id ?? request('group_id')) === (string) $group->id)>
                    {{ $group->name }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Group services together in the sidebar and user dashboard.</small>
        @error('service_group_id')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label text-dark">Or Create New Group (Optional)</label>
        <input type="text"
               name="new_group_name"
               class="form-control @error('new_group_name') is-invalid @enderror"
               value="{{ old('new_group_name') }}"
               placeholder="Type a new group name to create & assign...">
        <small class="text-muted">Leave blank to use the selected group above.</small>
        @error('new_group_name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label text-dark">Service Name <span class="text-danger">*</span></label>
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
        <label class="form-label text-dark">Short Tagline (shown in sidebar)</label>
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
        <label class="form-label text-dark">Service Price (TK) <span class="text-danger">*</span></label>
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
        <label class="form-label text-dark">Service Icon (Image, max 5MB)</label>
        <input type="file"
               name="icon"
               id="serviceIconInput"
               class="form-control @error('icon') is-invalid @enderror"
               accept="image/jpeg,image/png,image/gif,image/webp">
        <small class="text-muted d-block mt-1">Shown in sidebar alongside service name &amp; tagline (JPG, PNG, GIF, WEBP, max 5MB).</small>
        <div id="serviceIconError" class="text-danger small mt-1" style="display:none;"></div>
        @error('icon')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror

        <div id="serviceIconPreviewWrap" class="mt-2 d-flex align-items-center" style="{{ ($isEdit && $service->icon_path) ? '' : 'display:none !important;' }} gap: 12px;">
            <img id="serviceIconPreview"
                 src="{{ ($isEdit && $service->icon_path) ? service_media_url($service->icon_path) : '' }}"
                 alt="Icon Preview"
                 style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
            <div>
                <div id="serviceIconMeta" class="small text-dark">
                    {{ ($isEdit && $service->icon_path) ? 'Current Icon' : '' }}
                </div>
                <button type="button" id="clearServiceIconBtn" class="btn btn-xs btn-outline-danger btn-sm mt-1">
                    Remove Selected
                </button>
            </div>
        </div>
        @if ($isEdit && $service->icon_path)
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="remove_icon" value="1" id="removeIconCheck"
                       {{ old('remove_icon') ? 'checked' : '' }}>
                <label class="form-check-label text-danger small" for="removeIconCheck">
                    Remove existing icon
                </label>
            </div>
        @endif
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label text-dark d-block">Service Status</label>
        <div class="p-2 rounded light-surface d-flex align-items-center" style="min-height: 44px;">
            <div class="form-check mb-0">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       id="serviceIsActive"
                       {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label text-dark" for="serviceIsActive">
                    Active (Visible to Users)
                </label>
            </div>
        </div>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label text-dark">Notice / Instructions (Optional)</label>
        <textarea name="description"
                  rows="2"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="This will be shown at the top of the user application form...">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr class="my-4" style="border-color: #e2e8f0;">

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
    <div>
        <h4 class="mb-0 text-dark">Form Fields Builder (Google Form Style)</h4>
        <small class="text-muted">Add input fields, textareas, dropdowns, radio choices, checkboxes, image uploads, or restricted file uploads.</small>
    </div>
    <button type="button" class="btn btn-success" id="addFieldBtn">
        <i class="fa fa-plus mr-1"></i> Add Field
    </button>
</div>

@error('fields')
    <div class="text-danger small mb-2">{{ $message }}</div>
@enderror

<div id="fieldsBuilderContainer"></div>

<!-- Remove Form Field Confirmation Modal -->
<div class="modal fade" id="deleteFieldModal" tabindex="-1" role="dialog" aria-labelledby="deleteFieldModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="deleteFieldModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Remove Field
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="deleteFieldModalBody">
                Are you sure you want to remove this form field?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDeleteFieldBtn" class="btn btn-danger">Yes, Remove</button>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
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
    const initialFields = Array.isArray(@json($initialFields))
        ? @json($initialFields)
        : Object.values(@json($initialFields) || {});
    const serverErrors = @json($errors->getMessages());

    const container = document.getElementById('fieldsBuilderContainer');
    const deleteFieldModalBody = document.getElementById('deleteFieldModalBody');
    const confirmDeleteFieldBtn = document.getElementById('confirmDeleteFieldBtn');
    let pendingFieldCardToRemove = null;
    let fieldCounter = 0;

    if (confirmDeleteFieldBtn) {
        confirmDeleteFieldBtn.addEventListener('click', function () {
            if (pendingFieldCardToRemove && container.querySelectorAll('.builder-field-card').length > 1) {
                pendingFieldCardToRemove.remove();
                refreshFieldTitles();
            }
            pendingFieldCardToRemove = null;
            if (window.jQuery) {
                window.jQuery('#deleteFieldModal').modal('hide');
            }
        });
    }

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
        card.style.cssText = 'border: 1px solid #cbd5e1; background: #ffffff;';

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
                    <label class="form-check-label text-dark" for="ft_${idx}_${key}">${escapeHtml(spec.label)}</label>
                </div>
            `;
        });

        const labelError = serverErrors[`fields.${errorIdx}.label`] ? serverErrors[`fields.${errorIdx}.label`][0] : '';
        const optionsError = serverErrors[`fields.${errorIdx}.options`] ? serverErrors[`fields.${errorIdx}.options`][0] : '';
        const fileTypesError = serverErrors[`fields.${errorIdx}.allowed_file_types`] ? serverErrors[`fields.${errorIdx}.allowed_file_types`][0] : '';

        card.innerHTML = `
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center py-2" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <span class="font-weight-bold text-dark field-order-title">Question / Field</span>
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm move-up-btn" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm move-down-btn" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-info btn-sm duplicate-field-btn" title="Duplicate"><i class="fa fa-copy"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-danger btn-sm remove-field-btn" title="Remove"><i class="fa fa-trash"></i></button>
                </div>
            </div>
            <div class="card-body p-3">
                <input type="hidden" name="fields[${idx}][id]" value="${escapeHtml(data.id || '')}">
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <label class="form-label text-dark small">Field Label / Question <span class="text-danger">*</span></label>
                        <input type="text"
                               name="fields[${idx}][label]"
                               class="form-control field-label-input ${labelError ? 'is-invalid' : ''}"
                               placeholder="e.g. Full Name, Gender, NID Photo..."
                               value="${escapeHtml(data.label || '')}"
                               required>
                        ${labelError ? `<div class="invalid-feedback d-block">${escapeHtml(labelError)}</div>` : ''}
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label text-dark small">Input Type <span class="text-danger">*</span></label>
                        <select name="fields[${idx}][type]" class="form-control field-type-select">
                            ${typeOptionsHtml}
                        </select>
                    </div>
                    <div class="col-md-3 mb-2 d-flex align-items-end">
                        <div class="p-2 rounded light-surface w-100">
                            <div class="form-check mb-0">
                                <input type="hidden" name="fields[${idx}][is_required]" value="0">
                                <input class="form-check-input field-required-input"
                                       type="checkbox"
                                       id="req_${idx}"
                                       name="fields[${idx}][is_required]"
                                       value="1"
                                       ${isReq ? 'checked' : ''}>
                                <label class="form-check-label text-dark" for="req_${idx}">Required</label>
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

                <div class="options-section mt-3 p-3 rounded" style="background: #f5f7ff; border: 1px dashed #a5b4fc;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small font-weight-bold text-dark">Options List</span>
                        <button type="button" class="btn btn-sm btn-outline-primary add-option-btn">
                            <i class="fa fa-plus mr-1"></i> Add Option
                        </button>
                    </div>
                    <div class="options-list"></div>
                    ${optionsError ? `<div class="text-danger small mt-1">${escapeHtml(optionsError)}</div>` : ''}
                </div>

                <div class="file-types-section mt-3 p-3 rounded" style="background: #f0fdf4; border: 1px dashed #86efac;">
                    <div class="small font-weight-bold text-dark mb-2">Allowed File Types (User can only upload checked types, max 5MB):</div>
                    <div>${fileCheckboxesHtml}</div>
                    ${fileTypesError ? `<div class="text-danger small mt-1">${escapeHtml(fileTypesError)}</div>` : ''}
                </div>

                <div class="image-info-section mt-3 p-2 rounded small" style="background: #ecfeff; border: 1px solid #a5f3fc; color: #0e7490;">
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
                pendingFieldCardToRemove = null;
                if (deleteFieldModalBody) {
                    deleteFieldModalBody.textContent = 'A service must have at least one form field.';
                }
                if (confirmDeleteFieldBtn) {
                    confirmDeleteFieldBtn.style.display = 'none';
                }
            } else {
                pendingFieldCardToRemove = card;
                const labelVal = card.querySelector('.field-label-input')?.value?.trim();
                if (deleteFieldModalBody) {
                    deleteFieldModalBody.textContent = labelVal
                        ? 'Are you sure you want to remove the field "' + labelVal + '"?'
                        : 'Are you sure you want to remove this form field?';
                }
                if (confirmDeleteFieldBtn) {
                    confirmDeleteFieldBtn.style.display = '';
                }
            }
            if (window.jQuery) {
                window.jQuery('#deleteFieldModal').modal('show');
            }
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
        const errKey = f && f.error_key !== undefined ? f.error_key : idx;
        container.appendChild(buildFieldCard(f, errKey));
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
