@php
    $pickerId = $pickerId ?? 'iconPicker_' . uniqid();
    $defaultIconClass = $defaultIconClass ?? 'fas fa-folder';
    $ignoreOld = $ignoreOld ?? false;
    $rawIconClass = $ignoreOld ? ($iconClass ?? $defaultIconClass) : old('icon_class', $iconClass ?? $defaultIconClass);
    $currentIconClass = normalize_fa_icon_class($rawIconClass, $defaultIconClass);
    $hasExistingImage = !empty($iconPath);
    $removeChecked = !$ignoreOld && (string) old('remove_icon', '0') === '1';
    $showImagePreview = $hasExistingImage && !$removeChecked;
    $existingImageUrl = $hasExistingImage ? service_media_url($iconPath) : '';
    $compact = $compact ?? false;
    $boxSize = $compact ? 48 : 64;
    $removeCheckboxId = $pickerId === 'serviceIconPicker' ? 'removeIconCheck' : 'removeIconCheck_' . $pickerId;
@endphp

<div class="icon-picker-widget"
     id="{{ $pickerId }}"
     data-default-icon="{{ $defaultIconClass }}"
     data-has-existing-image="{{ $hasExistingImage ? '1' : '0' }}"
     data-existing-image-url="{{ $existingImageUrl }}">
    <input type="hidden" name="icon_class" class="ip-icon-class-input" value="{{ $currentIconClass }}">
    @if (!$hasExistingImage)
        <input type="hidden" name="remove_icon" class="ip-remove-icon-input" value="0">
    @endif

    @if (!empty($label))
        <label class="form-label text-dark d-block">{{ $label }}</label>
    @endif

    <div class="d-flex flex-wrap align-items-center p-2 px-3 rounded light-surface" style="gap: 12px;">
        <button type="button"
                class="ip-preview-box d-inline-flex align-items-center justify-content-center rounded border p-0 bg-white flex-shrink-0"
                title="Click to select Font Awesome icon"
                style="width: {{ $boxSize }}px; height: {{ $boxSize }}px; border-color: #cbd5e1 !important; cursor: pointer; overflow: hidden; color: #4f46e5;">
            <img src="{{ $showImagePreview ? $existingImageUrl : '' }}"
                 alt="Icon Preview"
                 class="ip-preview-img"
                 style="width: 100%; height: 100%; object-fit: cover; {{ $showImagePreview ? '' : 'display: none;' }}">
            <i class="{{ $currentIconClass }} ip-preview-fa"
               style="font-size: {{ $compact ? '20px' : '26px' }}; {{ $showImagePreview ? 'display: none;' : '' }}"></i>
        </button>

        <div style="flex: 1; min-width: 190px;">
            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                <button type="button" class="btn btn-sm btn-outline-primary ip-open-modal-btn">
                    <i class="fas fa-shapes mr-1"></i> Select Icon
                </button>

                <label class="btn btn-sm btn-outline-secondary mb-0 ip-upload-label" style="cursor: pointer;">
                    <i class="fas fa-upload mr-1"></i> Upload Image
                    <input type="file"
                           name="icon"
                           class="ip-file-input d-none"
                           accept="image/jpeg,image/png,image/gif,image/webp">
                </label>

                <button type="button"
                        class="btn btn-sm btn-outline-danger ip-remove-image-btn"
                        style="{{ $showImagePreview ? '' : 'display: none;' }}">
                    <i class="fas fa-times mr-1"></i> Remove Image
                </button>
            </div>

            <div class="small text-muted mt-1 ip-status-text">
                @if ($showImagePreview)
                    Using uploaded image (or click <strong>Select Icon</strong> to switch)
                @else
                    Icon: <code class="text-primary">{{ $currentIconClass }}</code>
                @endif
            </div>
            @if ($hasExistingImage)
                <div class="form-check mt-1">
                    <input class="form-check-input ip-remove-icon-input"
                           type="checkbox"
                           name="remove_icon"
                           value="1"
                           id="{{ $removeCheckboxId }}"
                           {{ $removeChecked ? 'checked' : '' }}>
                    <label class="form-check-label text-danger small" for="{{ $removeCheckboxId }}">
                        Remove existing image
                    </label>
                </div>
            @endif
            <div class="text-danger small mt-1 ip-error-text" style="display: none;"></div>
            @error('icon')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @error('icon_class')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @if (!empty($hint))
        <small class="text-muted d-block mt-1">{{ $hint }}</small>
    @endif
</div>
