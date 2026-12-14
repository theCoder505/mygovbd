@php
    $fileUrl = service_media_url($path);
    $fileExt = strtolower($ext ?? pathinfo($path, PATHINFO_EXTENSION));
    $isImageFile = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    $isCompact = ! empty($compact);

    $iconClass = match ($fileExt) {
        'pdf' => 'fas fa-file-pdf text-danger',
        'doc', 'docx' => 'fas fa-file-word text-primary',
        'xls', 'xlsx' => 'fas fa-file-excel text-success',
        default => 'fas fa-file-alt text-secondary',
    };
@endphp

@if ($isImageFile)
    <a href="{{ $fileUrl }}" target="_blank" class="d-inline-block align-middle" title="Open image">
        @if ($isCompact)
            <img src="{{ $fileUrl }}"
                 alt="Uploaded image"
                 style="width: 32px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid #cbd5e1; cursor: pointer;">
        @else
            <img src="{{ $fileUrl }}"
                 alt="Uploaded image"
                 style="max-width: 100%; max-height: {{ $maxHeight ?? '220px' }}; border-radius: 6px; border: 1px solid #cbd5e1; cursor: pointer;">
        @endif
    </a>
@else
    <a href="{{ $fileUrl }}"
       target="_blank"
       title="Open file"
       class="d-inline-flex align-items-center justify-content-center rounded align-middle"
       style="{{ $isCompact
            ? 'width: 32px; height: 32px; background: #ffffff; border: 1px solid #cbd5e1; text-decoration: none;'
            : 'width: 68px; height: 68px; background: #ffffff; border: 1px solid #cbd5e1; text-decoration: none;' }}">
        <i class="{{ $iconClass }}" style="font-size: {{ $isCompact ? '18px' : '34px' }};"></i>
    </a>
@endif
