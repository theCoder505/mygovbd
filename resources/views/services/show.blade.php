@extends('layouts.app')

@section('page-title', $service->name)

@section('css')
    @include('services._light-theme')
    <style>
        .image-preview-box {
            display: none;
            margin-top: 10px;
            padding: 10px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
        }

        .image-preview-box img {
            max-width: 220px;
            max-height: 180px;
            border-radius: 6px;
            object-fit: contain;
            display: block;
            margin-bottom: 6px;
        }

        input[type="radio"] {
            display: block;
        }

        .choice-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .choice-box div label {
            cursor: pointer;
        }

        /* Service description ticker (breaking-news style, right to left) */
        .service-ticker {
            display: flex;
            align-items: stretch;
            overflow: hidden;
            background: #fff5f5;
            border: 1px solid #fecaca !important;
        }

        .service-ticker-label {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            background: #c81e2b;
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            z-index: 1;
        }

        .service-ticker-viewport {
            position: relative;
            flex: 1;
            min-width: 0;
            height: 44px;
            overflow: hidden;
            cursor: pointer;
        }

        .service-ticker-track {
            position: absolute;
            top: 0;
            left: 0;
            height: 44px;
            line-height: 44px;
            white-space: nowrap;
            will-change: transform;
            visibility: hidden;
            color: #7f1d1d;
            font-weight: 600;
            /* shown by JS once measured, so it never flashes at the left */
        }

        .service-ticker-track.is-scrolling {
            visibility: visible;
            animation-name: serviceTickerScroll;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
        }

        .service-ticker:hover .service-ticker-track.is-scrolling {
            animation-play-state: paused;
        }

        /* Enters from the right edge, exits past the left edge, then restarts */
        @keyframes serviceTickerScroll {
            from {
                transform: translateX(var(--ticker-start, 100%));
            }

            to {
                transform: translateX(var(--ticker-end, -100%));
            }
        }

        @media (max-width: 576px) {
            .service-ticker-label {
                padding: 10px 10px;
                font-size: 11px;
            }
        }

        .service-info-alert {
            background: #ecfdf5;
            border: 1px solid #86efac;
            border-left: 4px solid #16a34a;
            color: #14532d;
            border-radius: 8px;
            padding: 12px 16px;
        }

        .service-info-alert-title {
            font-weight: 700;
            color: #15803d;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .field-reference-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 8px;
        }

        .field-reference-box img {
            max-width: 100%;
            max-height: 150px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            object-fit: contain;
            display: block;
            cursor: pointer;
        }
    </style>
@endsection

@section('main-content')
    @php
        $isAdmin = (int) auth()->user()->role === 1;
        $price = (float) $service->price;
        $hasEnoughBalance = $isAdmin || $price <= 0 || $walletBalance >= $price;
    @endphp

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 16px;">
                <div class="d-flex align-items-center" style="gap: 14px;">
                    @if ($service->icon_path)
                        <img src="{{ service_media_url($service->icon_path) }}" alt="{{ $service->name }}"
                            style="width: 56px; height: 56px; object-fit: cover; border-radius: 10px; border: 1px solid #cbd5e1;">
                    @else
                        <span class="d-inline-flex align-items-center justify-content-center rounded"
                            style="width: 56px; height: 56px; background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; font-size: 24px;">
                            <i class="{{ $service->resolvedIconClass() }}"></i>
                        </span>
                    @endif
                    <div>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                            <h3 class="mb-1 text-dark">{{ $service->name }}</h3>
                            @if ($service->group)
                                <span class="badge badge-primary px-2 py-1 d-inline-flex align-items-center" style="font-size: 11px; gap: 5px;">
                                    @if ($service->group->icon_path)
                                        <img src="{{ service_media_url($service->group->icon_path) }}" alt="{{ $service->group->name }}" style="width: 14px; height: 14px; object-fit: cover; border-radius: 3px;">
                                    @else
                                        <i class="{{ $service->group->resolvedIconClass() }}"></i>
                                    @endif
                                    <span>{{ $service->group->name }}</span>
                                </span>
                            @endif
                        </div>
                        @if ($service->tagline)
                            <p class="text-muted mb-0">{{ $service->tagline }}</p>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                    <div class="px-3 py-2 rounded"
                        style="background: #eef2ff; border: 1px solid #c7d2fe;">
                        <div class="small text-muted">Service Fee</div>
                        <div class="font-weight-bold text-dark">
                            {{ $price > 0 ? number_format($price, 2) . ' TK' : 'Free' }}
                        </div>
                    </div>
                    @if (!$isAdmin)
                        <div class="px-3 py-2 rounded"
                            style="background: {{ $hasEnoughBalance ? '#ecfdf5' : '#fef2f2' }}; border: 1px solid {{ $hasEnoughBalance ? '#a7f3d0' : '#fecaca' }};">
                            <div class="small text-muted">Your Wallet Balance</div>
                            <div class="font-weight-bold {{ $hasEnoughBalance ? 'text-success' : 'text-danger' }}">
                                {{ number_format($walletBalance, 2) }} TK
                            </div>
                        </div>
                    @endif
                    @if ($isAdmin)
                        <a href="{{ route('admin.services.submissions', $service->id) }}"
                            class="btn btn-submissions-dark btn-sm">
                            <i class="fa fa-inbox mr-1"></i> Admin Results
                        </a>
                    @endif
                </div>
            </div>

            @if ($service->description)
                @php $tickerDescription = trim(preg_replace('/\s+/', ' ', $service->description)); @endphp
                <div class="mt-3 rounded service-ticker" aria-label="{{ $tickerDescription }}">
                    <span class="service-ticker-label"><i class="fa fa-bullhorn mr-1"></i>Notice</span>
                    <div class="service-ticker-viewport">
                        <div class="service-ticker-track">
                            <span class="service-ticker-text">{{ $tickerDescription }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @if (!empty($service->information))
                <div class="mt-3 service-info-alert" role="alert">
                    <div class="service-info-alert-title">
                        <i class="fa fa-info-circle mr-1"></i> Information
                    </div>
                    <div style="white-space: pre-wrap;">{{ $service->information }}</div>
                </div>
            @endif
        </div>
    </div>

    @if (!$service->is_active)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-3 text-warning">
                <i class="fa fa-ban mr-1"></i>
                <strong>Service Disabled:</strong> This service is currently disabled by the administrator. New applications
                cannot be submitted at this time.
            </div>
        </div>
    @else
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-dark"><i class="fa fa-edit text-primary mr-2"></i>Application Form</h4>
                @if (!$isAdmin && $price > 0)
                    <span class="badge badge-info px-2 py-1">{{ number_format($price, 2) }} TK will be deducted from
                        wallet</span>
                @endif
            </div>
            <div class="card-body p-4">
                @if (!$hasEnoughBalance)
                    <div class="p-3 rounded mb-3 d-flex flex-wrap justify-content-between align-items-center"
                        style="gap: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;">
                        <div>
                            <strong>Insufficient Wallet Balance:</strong> You need <strong>{{ number_format($price, 2) }}
                                TK</strong>, but your current balance is <strong>{{ number_format($walletBalance, 2) }}
                                TK</strong>.
                        </div>
                        <a href="{{ route('recharge') }}" class="btn btn-sm btn-warning font-weight-bold">
                            <i class="fa fa-plus-circle mr-1"></i> Recharge Account
                        </a>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="text-danger small mb-3">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('services.submit', $service->slug) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        @foreach ($service->fields as $field)
                            @php
                                $key = $field->field_key;
                                $inputName = "fields[{$key}]";
                                $errorKey = "fields.{$key}";
                                $oldVal = old("fields.{$key}");
                                $colClass = in_array($field->type, ['textarea', 'radio', 'checkbox'], true)
                                    ? 'col-md-12'
                                    : 'col-md-6';
                            @endphp

                            <div class="{{ $colClass }} mb-3">
                                <label class="form-label text-dark font-weight-bold">
                                    {{ $field->label }}
                                    @if ($field->is_required)
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>

                                @if (!empty($field->reference_image_path))
                                    @php $refImgUrl = service_media_url($field->reference_image_path); @endphp
                                    <div class="field-reference-box">
                                        <div class="small text-muted mb-1">
                                            <i class="fa fa-image text-info mr-1"></i>Reference Image
                                            <a href="{{ $refImgUrl }}" target="_blank" class="ml-1 small text-primary">(Click to open full size)</a>
                                        </div>
                                        <a href="{{ $refImgUrl }}" target="_blank" title="Open reference image in new tab" class="d-inline-block">
                                            <img src="{{ $refImgUrl }}" alt="{{ $field->label }} reference">
                                        </a>
                                    </div>
                                @endif

                                @if ($field->type === 'text')
                                    <input type="text" name="{{ $inputName }}"
                                        class="form-control @error($errorKey) is-invalid @enderror"
                                        value="{{ is_string($oldVal) ? $oldVal : '' }}"
                                        placeholder="{{ $field->placeholder }}"
                                        {{ $field->is_required ? 'required' : '' }}>
                                @elseif ($field->type === 'number')
                                    <input type="number" step="any" name="{{ $inputName }}"
                                        class="form-control @error($errorKey) is-invalid @enderror"
                                        value="{{ is_string($oldVal) || is_numeric($oldVal) ? $oldVal : '' }}"
                                        placeholder="{{ $field->placeholder }}"
                                        {{ $field->is_required ? 'required' : '' }}>
                                @elseif ($field->type === 'date')
                                    <input type="date" name="{{ $inputName }}"
                                        class="form-control @error($errorKey) is-invalid @enderror"
                                        value="{{ is_string($oldVal) ? $oldVal : '' }}"
                                        {{ $field->is_required ? 'required' : '' }}>
                                @elseif ($field->type === 'textarea')
                                    <textarea name="{{ $inputName }}" rows="3" class="form-control @error($errorKey) is-invalid @enderror"
                                        placeholder="{{ $field->placeholder }}" {{ $field->is_required ? 'required' : '' }}>{{ is_string($oldVal) ? $oldVal : '' }}</textarea>
                                @elseif ($field->type === 'select')
                                    <select name="{{ $inputName }}"
                                        class="form-control @error($errorKey) is-invalid @enderror"
                                        {{ $field->is_required ? 'required' : '' }}>
                                        <option value="">-- Select Option --</option>
                                        @foreach ($field->options ?? [] as $opt)
                                            <option value="{{ $opt }}" @selected($oldVal === $opt)>
                                                {{ $opt }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($field->type === 'radio')
                                    <div class="p-2 choice-box">
                                        @foreach ($field->options ?? [] as $optIndex => $opt)
                                            <div class="form-check form-check-inline mr-4 my-1">
                                                <input class="form-check-input" type="radio" name="{{ $inputName }}"
                                                    id="radio_{{ $field->id }}_{{ $optIndex }}"
                                                    value="{{ $opt }}" @checked($oldVal === $opt)
                                                    {{ $field->is_required ? 'required' : '' }}>
                                                <label class="form-check-label text-dark"
                                                    for="radio_{{ $field->id }}_{{ $optIndex }}">
                                                    {{ $opt }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($field->type === 'checkbox')
                                    @php $oldChecked = is_array($oldVal) ? $oldVal : []; @endphp
                                    <div class="p-2 choice-box">
                                        @foreach ($field->options ?? [] as $optIndex => $opt)
                                            <div class="form-check form-check-inline mr-4 my-1">
                                                <input class="form-check-input" type="checkbox"
                                                    name="{{ $inputName }}[]"
                                                    id="chk_{{ $field->id }}_{{ $optIndex }}"
                                                    value="{{ $opt }}" @checked(in_array($opt, $oldChecked, true))>
                                                <label class="form-check-label text-dark"
                                                    for="chk_{{ $field->id }}_{{ $optIndex }}">
                                                    {{ $opt }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($field->type === 'image')
                                    <input type="file" name="{{ $inputName }}"
                                        id="file_input_{{ $field->id }}"
                                        class="form-control dynamic-upload-input @error($errorKey) is-invalid @enderror"
                                        accept="{{ $field->acceptAttribute() }}" data-field-id="{{ $field->id }}"
                                        data-allowed-ext="{{ implode(',', $field->allowedExtensions()) }}"
                                        data-is-image-field="1" {{ $field->is_required ? 'required' : '' }}>
                                    <small class="text-muted d-block mt-1">Allowed: JPG, PNG, GIF, WEBP (Max 5MB)</small>
                                    <div class="text-danger small mt-1" id="file_err_{{ $field->id }}"
                                        style="display:none;"></div>
                                    <div class="image-preview-box" id="preview_box_{{ $field->id }}">
                                        <img id="preview_img_{{ $field->id }}" src="" alt="Preview">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-dark" id="preview_meta_{{ $field->id }}"></small>
                                            <button type="button"
                                                class="btn btn-xs btn-outline-danger btn-sm clear-upload-btn"
                                                data-field-id="{{ $field->id }}">Clear</button>
                                        </div>
                                    </div>
                                @elseif ($field->type === 'file')
                                    <input type="file" name="{{ $inputName }}"
                                        id="file_input_{{ $field->id }}"
                                        class="form-control dynamic-upload-input @error($errorKey) is-invalid @enderror"
                                        accept="{{ $field->acceptAttribute() }}" data-field-id="{{ $field->id }}"
                                        data-allowed-ext="{{ implode(',', $field->allowedExtensions()) }}"
                                        data-allowed-labels="{{ $field->allowedFileLabels() }}" data-is-image-field="0"
                                        {{ $field->is_required ? 'required' : '' }}>
                                    <small class="text-muted d-block mt-1">
                                        Allowed file types: <span
                                            class="text-primary font-weight-bold">{{ $field->allowedFileLabels() }}</span> (Max 5MB)
                                    </small>
                                    <div class="text-danger small mt-1" id="file_err_{{ $field->id }}"
                                        style="display:none;"></div>
                                    <div class="image-preview-box" id="preview_box_{{ $field->id }}">
                                        <img id="preview_img_{{ $field->id }}" src="" alt="Preview"
                                             style="display:none;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-dark" id="preview_meta_{{ $field->id }}"></small>
                                            <button type="button"
                                                class="btn btn-xs btn-outline-danger btn-sm clear-upload-btn"
                                                data-field-id="{{ $field->id }}">Clear</button>
                                        </div>
                                    </div>
                                @endif

                                @error($errorKey)
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                        <small class="text-muted">
                            @if ($isAdmin)
                                Admin test mode: no wallet fee will be deducted.
                            @elseif ($price > 0)
                                Submitting this form will deduct <strong>{{ number_format($price, 2) }} TK</strong> from
                                your wallet.
                            @else
                                This service is free of charge.
                            @endif
                        </small>
                        <button type="submit" class="btn btn-primary btn-lg" {{ !$hasEnoughBalance ? 'disabled' : '' }}>
                            <i class="fa fa-paper-plane mr-1"></i>
                            Submit Application
                            @if (!$isAdmin && $price > 0)
                                ({{ number_format($price, 2) }} TK)
                            @endif
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- User's Submissions / Results List for this Service -->
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0 text-dark"><i class="fa fa-list-alt text-primary mr-2"></i>My Submissions &amp; Results</h4>
            <span class="badge badge-secondary">{{ $submissions->total() }} Total</span>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-light-custom">
                    <thead>
                        <tr>
                            <th>Submitted Data</th>
                            <th>Fee Paid</th>
                            <th>Status</th>
                            <th>Admin Result / Note</th>
                            <th>Date</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($submissions as $key => $submission)
                            <tr>
                                <td class="special_td" style="max-width: 280px;">
                                    @foreach (collect($submission->form_data ?? [])->take(3) as $entry)
                                        <div class="small mb-1">
                                            <span class="text-muted">{{ $entry['label'] ?? 'Field' }}:</span>
                                            @if (($entry['type'] ?? '') === 'image' && !empty($entry['value']))
                                                <span class="ml-1">
                                                    @include('services._file-preview', [
                                                        'path' => $entry['value'],
                                                        'compact' => true,
                                                    ])
                                                </span>
                                            @elseif (($entry['type'] ?? '') === 'file' && !empty($entry['value']))
                                                <span class="ml-1">
                                                    @include('services._file-preview', [
                                                        'path' => $entry['value'],
                                                        'ext' => $entry['extension'] ?? pathinfo($entry['value'], PATHINFO_EXTENSION),
                                                        'compact' => true,
                                                    ])
                                                </span>
                                            @elseif (is_array($entry['value'] ?? null))
                                                <span
                                                    class="text-dark">{{ implode(', ', $entry['value']) ?: '-' }}</span>
                                            @else
                                                <span
                                                    class="text-dark">{{ \Illuminate\Support\Str::limit((string) ($entry['value'] ?? '-'), 40) }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    <span
                                        class="badge badge-secondary">{{ number_format($submission->amount_charged, 2) }}
                                        TK</span>
                                </td>
                                <td>
                                    <span
                                        class="badge {{ $submission->statusBadgeClass() }}">{{ $submission->status }}</span>
                                </td>
                                <td class="special_td" style="max-width: 240px;">
                                    @if ($submission->admin_note)
                                        <div class="small text-dark">
                                            {{ \Illuminate\Support\Str::limit($submission->admin_note, 65) }}</div>
                                    @else
                                        <span class="small text-muted">Awaiting review</span>
                                    @endif
                                    @if ($submission->result_file_path)
                                        <div class="mt-1">
                                            @include('services._file-preview', [
                                                'path' => $submission->result_file_path,
                                                'ext' => pathinfo($submission->result_file_name ?: $submission->result_file_path, PATHINFO_EXTENSION),
                                                'compact' => true,
                                            ])
                                        </div>
                                    @endif
                                </td>
                                <td class="special_td">
                                    <small
                                        class="text-dark">{{ $submission->created_at->format('d M, Y h:i A') }}</small>
                                </td>
                                <td class="special_td">
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        <a href="{{ route('services.submissions.show', [$service->slug, $submission->id]) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fa fa-external-link-alt mr-1"></i> Details
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal"
                                            data-target="#userSubmissionModal{{ $submission->id }}">
                                            <i class="fa fa-eye mr-1"></i> View
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    You have not submitted this service form yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                <small class="text-muted">
                    Showing {{ $submissions->firstItem() ?? 0 }} to {{ $submissions->lastItem() ?? 0 }} of
                    {{ $submissions->total() }} results
                </small>
                {{ $submissions->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    @foreach ($submissions as $submission)
        <div class="modal fade" id="userSubmissionModal{{ $submission->id }}" tabindex="-1" role="dialog"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content text-dark">
                    <div class="modal-header">
                        <h5 class="modal-title text-dark">
                            {{ $service->name }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 p-2 rounded light-surface">
                            <div>
                                <span
                                    class="badge {{ $submission->statusBadgeClass() }} mr-2">{{ $submission->status }}</span>
                                <small class="text-muted">Submitted
                                    {{ $submission->created_at->format('d M, Y h:i A') }}</small>
                            </div>
                            <span class="badge badge-info">Paid: {{ number_format($submission->amount_charged, 2) }}
                                TK</span>
                        </div>

                        @if ($submission->admin_note || $submission->result_file_path)
                            <div class="p-3 rounded mb-3"
                                style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <h6 class="text-success mb-1"><i class="fa fa-check-circle mr-1"></i>Admin Result /
                                    Remarks</h6>
                                @if ($submission->admin_note)
                                    <p class="mb-2 text-dark">
                                        {{ $submission->admin_note }}</p>
                                @endif
                                @if ($submission->result_file_path)
                                    <div class="mt-2">
                                        @include('services._file-preview', [
                                            'path' => $submission->result_file_path,
                                            'ext' => pathinfo($submission->result_file_name ?: $submission->result_file_path, PATHINFO_EXTENSION),
                                            'maxHeight' => '220px',
                                        ])
                                    </div>
                                @endif
                            </div>
                        @endif

                        <h6 class="text-dark mb-2">Submitted Details</h6>
                        @foreach ($submission->form_data ?? [] as $entry)
                            <div class="p-2 mb-2 rounded light-surface">
                                <div class="small text-muted">{{ $entry['label'] ?? 'Field' }}</div>
                                @if (($entry['type'] ?? '') === 'image' && !empty($entry['value']))
                                    <div class="mt-1">
                                        @include('services._file-preview', [
                                            'path' => $entry['value'],
                                            'maxHeight' => '240px',
                                        ])
                                    </div>
                                @elseif (($entry['type'] ?? '') === 'file' && !empty($entry['value']))
                                    <div class="mt-1">
                                        @include('services._file-preview', [
                                            'path' => $entry['value'],
                                            'ext' => $entry['extension'] ?? pathinfo($entry['value'], PATHINFO_EXTENSION),
                                            'maxHeight' => '240px',
                                        ])
                                    </div>
                                @elseif (is_array($entry['value'] ?? null))
                                    <div class="text-dark">{{ implode(', ', $entry['value']) ?: '-' }}</div>
                                @else
                                    <div class="text-dark" style="white-space: pre-wrap;">{{ ($entry['value'] ?? '') !== '' ? $entry['value'] : '-' }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@section('javascript')
    <script>
        (function() {
            const maxBytes = 5 * 1024 * 1024; // 5MB

            document.querySelectorAll('.dynamic-upload-input').forEach(function(input) {
                input.addEventListener('change', function() {
                    const fieldId = this.dataset.fieldId;
                    const allowedExts = (this.dataset.allowedExt || '').split(',').map(s => s.trim()
                        .toLowerCase()).filter(Boolean);
                    const allowedLabels = this.dataset.allowedLabels || 'JPG, PNG, GIF, WEBP';
                    const errEl = document.getElementById('file_err_' + fieldId);
                    const boxEl = document.getElementById('preview_box_' + fieldId);
                    const imgEl = document.getElementById('preview_img_' + fieldId);
                    const metaEl = document.getElementById('preview_meta_' + fieldId);

                    errEl.style.display = 'none';
                    errEl.textContent = '';

                    const file = this.files && this.files[0];
                    if (!file) {
                        boxEl.style.display = 'none';
                        return;
                    }

                    if (file.size > maxBytes) {
                        errEl.textContent = 'File size must not exceed 5MB.';
                        errEl.style.display = 'block';
                        this.value = '';
                        boxEl.style.display = 'none';
                        return;
                    }

                    const ext = file.name.split('.').pop().toLowerCase();
                    if (allowedExts.length > 0 && !allowedExts.includes(ext)) {
                        errEl.textContent = 'Invalid file type. Allowed: ' + allowedLabels;
                        errEl.style.display = 'block';
                        this.value = '';
                        boxEl.style.display = 'none';
                        return;
                    }

                    const sizeText = file.size >= 1024 * 1024 ?
                        (file.size / (1024 * 1024)).toFixed(2) + ' MB' :
                        (file.size / 1024).toFixed(1) + ' KB';

                    metaEl.textContent = file.name + ' (' + sizeText + ')';
                    boxEl.style.display = 'block';

                    if (file.type && file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            imgEl.src = e.target.result;
                            imgEl.style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    } else {
                        imgEl.src = '';
                        imgEl.style.display = 'none';
                    }
                });
            });

            document.querySelectorAll('.clear-upload-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const fieldId = this.dataset.fieldId;
                    const input = document.getElementById('file_input_' + fieldId);
                    const boxEl = document.getElementById('preview_box_' + fieldId);
                    const imgEl = document.getElementById('preview_img_' + fieldId);
                    const errEl = document.getElementById('file_err_' + fieldId);
                    if (input) input.value = '';
                    if (imgEl) imgEl.src = '';
                    if (boxEl) boxEl.style.display = 'none';
                    if (errEl) errEl.style.display = 'none';
                });
            });

            // Service description ticker (TV breaking-news style):
            // text starts just outside the right edge, travels fully across to the
            // left edge, disappears, then starts again from the right. Constant speed.
            const ticker = document.querySelector('.service-ticker');
            if (ticker) {
                const viewport = ticker.querySelector('.service-ticker-viewport');
                const track = ticker.querySelector('.service-ticker-track');
                const speedPxPerSecond = 90;

                function updateTicker() {
                    if (!viewport || !track) return;
                    const viewportWidth = viewport.clientWidth;
                    const textWidth = track.scrollWidth;
                    if (!viewportWidth || !textWidth) return;

                    const distance = viewportWidth + textWidth;
                    track.style.setProperty('--ticker-start', viewportWidth + 'px');
                    track.style.setProperty('--ticker-end', '-' + textWidth + 'px');
                    track.style.animationDuration = (distance / speedPxPerSecond) + 's';
                    track.classList.add('is-scrolling');
                }

                updateTicker();
                window.addEventListener('resize', updateTicker);
                window.addEventListener('load', updateTicker);
            }
        })();
    </script>
@endsection
