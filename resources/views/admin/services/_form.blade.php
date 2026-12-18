@php
    $isEdit = isset($service) && $service->exists;

    $existingRefById = $isEdit
        ? $service->fields->pluck('reference_image_path', 'id')->toArray()
        : [];

    $oldFields = old('fields');
    if (is_array($oldFields)) {
        $initialFields = collect($oldFields)->map(function ($field, $key) use ($existingRefById) {
            $fid = $field['id'] ?? '';
            $refPath = ($fid !== '' && isset($existingRefById[(int) $fid]))
                ? $existingRefById[(int) $fid]
                : ($field['existing_reference_image'] ?? null);

            return [
                'error_key' => $key,
                'id' => $fid,
                'label' => $field['label'] ?? '',
                'type' => $field['type'] ?? 'text',
                'placeholder' => $field['placeholder'] ?? '',
                'is_required' => ! empty($field['is_required']) ? 1 : 0,
                'options' => is_array($field['options'] ?? null) ? array_values($field['options']) : [],
                'allowed_file_types' => is_array($field['allowed_file_types'] ?? null) ? array_values($field['allowed_file_types']) : [],
                'reference_image_path' => $refPath ?: '',
                'reference_image_url' => $refPath ? service_media_url($refPath) : '',
                'remove_reference_image' => ! empty($field['remove_reference_image']) ? 1 : 0,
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
                'reference_image_path' => $field->reference_image_path ?? '',
                'reference_image_url' => $field->reference_image_path ? service_media_url($field->reference_image_path) : '',
                'remove_reference_image' => 0,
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
                'reference_image_path' => '',
                'reference_image_url' => '',
                'remove_reference_image' => 0,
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
        @include('admin.partials._icon-picker-field', [
            'pickerId' => 'serviceIconPicker',
            'label' => 'Service Icon (Font Awesome or Image, max 5MB)',
            'iconClass' => $service->icon_class ?? \App\Models\Service::DEFAULT_ICON_CLASS,
            'defaultIconClass' => \App\Models\Service::DEFAULT_ICON_CLASS,
            'iconPath' => ($isEdit && $service->icon_path) ? $service->icon_path : null,
            'hint' => 'Click Select Icon to choose from Font Awesome icons, or upload a custom image (JPG, PNG, GIF, WEBP, max 5MB).',
        ])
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

    <div class="col-md-6 mb-3">
        <label class="form-label text-dark">Notice (Scrolling Marquee, Optional)</label>
        <textarea name="description"
                  rows="3"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Shown as a scrolling notice marquee at the top of the service page...">{{ old('description', $service->description ?? '') }}</textarea>
        <small class="text-muted">Displayed in the red scrolling Notice ticker.</small>
        @error('description')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label text-dark">Information (Success Alert Box, Optional)</label>
        <textarea name="information"
                  rows="3"
                  class="form-control @error('information') is-invalid @enderror"
                  placeholder="Shown to users inside a green information box on the service page...">{{ old('information', $service->information ?? '') }}</textarea>
        <small class="text-muted">Displayed as a static green information box (separate from the Notice marquee).</small>
        @error('information')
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
    <a href="{{ route('admin.service-groups.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-folder-open mr-1"></i> Manage Groups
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

@include('admin.partials._icon-picker-modal')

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
        const refImageError = serverErrors[`fields.${errorIdx}.reference_image`] ? serverErrors[`fields.${errorIdx}.reference_image`][0] : '';
        const existingRefPath = data.reference_image_path || '';
        const existingRefUrl = data.reference_image_url || '';
        const removeRefChecked = Boolean(Number(data.remove_reference_image)) ? 'checked' : '';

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

                <div class="reference-image-section mt-3 p-3 rounded" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                    <label class="form-label text-dark small font-weight-bold mb-1">
                        <i class="fa fa-info-circle text-info mr-1"></i>Reference Image for Users (Optional, Max 5MB)
                    </label>
                    <small class="text-muted d-block mb-2">Upload a sample/example image to help users understand what to enter or upload for this field.</small>
                    <input type="hidden" name="fields[${idx}][existing_reference_image]" value="${escapeHtml(existingRefPath)}">
                    <input type="file"
                           name="fields[${idx}][reference_image]"
                           class="form-control form-control-sm field-ref-image-input ${refImageError ? 'is-invalid' : ''}"
                           accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                    <div class="text-danger small mt-1 field-ref-image-error" style="display: ${refImageError ? 'block' : 'none'};">${escapeHtml(refImageError)}</div>
                    <div class="mt-2 field-ref-new-preview" style="display: none;">
                        <div class="small text-success mb-1">New Reference Image Preview:</div>
                        <img src="" alt="Reference preview" style="max-height: 110px; max-width: 220px; border-radius: 6px; border: 1px solid #cbd5e1; object-fit: contain;">
                    </div>
                    ${existingRefUrl ? `
                        <div class="mt-2 p-2 rounded bg-white border field-ref-existing-wrap">
                            <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                                <a href="${escapeHtml(existingRefUrl)}" target="_blank" title="View full reference image">
                                    <img src="${escapeHtml(existingRefUrl)}" alt="Current reference image" style="max-height: 90px; max-width: 180px; border-radius: 6px; border: 1px solid #cbd5e1; object-fit: contain;">
                                </a>
                                <div class="form-check mb-0">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           id="remove_ref_${idx}"
                                           name="fields[${idx}][remove_reference_image]"
                                           value="1"
                                           ${removeRefChecked}>
                                    <label class="form-check-label text-danger small" for="remove_ref_${idx}">Remove reference image</label>
                                </div>
                            </div>
                        </div>
                    ` : ''}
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

        const refInput = card.querySelector('.field-ref-image-input');
        const refErrorEl = card.querySelector('.field-ref-image-error');
        const refNewPreviewWrap = card.querySelector('.field-ref-new-preview');
        const refNewPreviewImg = refNewPreviewWrap ? refNewPreviewWrap.querySelector('img') : null;
        if (refInput) {
            refInput.addEventListener('change', function () {
                if (refErrorEl) {
                    refErrorEl.style.display = 'none';
                    refErrorEl.textContent = '';
                }
                if (refNewPreviewWrap) {
                    refNewPreviewWrap.style.display = 'none';
                }
                const file = this.files && this.files[0];
                if (!file) return;

                if (file.size > 5 * 1024 * 1024) {
                    if (refErrorEl) {
                        refErrorEl.textContent = 'Reference image must not exceed 5MB.';
                        refErrorEl.style.display = 'block';
                    }
                    this.value = '';
                    return;
                }

                if (file.type && file.type.startsWith('image/') && refNewPreviewImg && refNewPreviewWrap) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        refNewPreviewImg.src = e.target.result;
                        refNewPreviewWrap.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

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
})();
</script>
@endsection
