@extends('layouts.app')

@section('page-title', $service->name . ' - Submission Details')

@section('css')
    @include('services._light-theme')
    <style>
        .field-value-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 12px;
            color: #0f172a;
        }
    </style>
@endsection

@section('main-content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
        <div class="d-flex align-items-center" style="gap: 12px;">
            @if ($service->icon_path)
                <img src="{{ service_media_url($service->icon_path) }}" alt="{{ $service->name }}"
                    style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
            @else
                <span class="d-inline-flex align-items-center justify-content-center rounded"
                    style="width: 48px; height: 48px; background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; font-size: 20px;">
                    <i class="{{ $service->resolvedIconClass() }}"></i>
                </span>
            @endif
            <div>
                <h3 class="mb-0 text-dark">{{ $service->name }} — Application Details</h3>
                <small class="text-muted">
                    Submission &middot; Submitted on {{ $submission->created_at->format('d M, Y h:i A') }}
                </small>
            </div>
        </div>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left mr-1"></i> Back to Service
            </a>
            <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa fa-bell mr-1"></i> My Notifications
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5 class="mb-0 text-dark"><i class="fa fa-info-circle text-primary mr-2"></i>Application Summary</h5>
                </div>
                <div class="card-body p-4 text-dark">
                    <p class="mb-2"><strong>Service:</strong> {{ $service->name }}</p>
                    <p class="mb-2"><strong>Fee Paid:</strong> <span class="badge badge-info">{{ number_format($submission->amount_charged, 2) }} TK</span></p>
                    <p class="mb-2">
                        <strong>Status:</strong>
                        <span class="badge {{ $submission->statusBadgeClass() }}">{{ $submission->status }}</span>
                        @if ($submission->refunded_at)
                            <span class="badge badge-info ml-1">Refunded</span>
                        @endif
                    </p>
                    <p class="mb-0"><strong>Submitted At:</strong> {{ $submission->created_at->format('d M, Y h:i A') }}</p>
                    @if ($submission->reviewed_at)
                        <p class="mb-0 mt-2 small text-muted">
                            Reviewed on {{ $submission->reviewed_at->format('d M, Y h:i A') }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0 text-dark"><i class="fa fa-check-circle text-success mr-2"></i>Admin Result &amp; Remarks</h5>
                </div>
                <div class="card-body p-4">
                    @if ($submission->admin_note || $submission->result_file_path)
                        <div class="p-3 rounded" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                            @if ($submission->admin_note)
                                <div class="text-dark mb-2" style="white-space: pre-wrap;">{{ $submission->admin_note }}</div>
                            @endif
                            @if ($submission->result_file_path)
                                <div class="mt-2">
                                    @include('services._file-preview', [
                                        'path' => $submission->result_file_path,
                                        'ext' => pathinfo($submission->result_file_name ?: $submission->result_file_path, PATHINFO_EXTENSION),
                                        'maxHeight' => '260px',
                                    ])
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-muted">No admin remarks or result file uploaded yet.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            @php
                $copyFormDataPayload = $submission->copyFormDataText();
            @endphp
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                    <h5 class="mb-0 text-dark"><i class="fa fa-file-alt text-primary mr-2"></i>Submitted Form Data</h5>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                        @if ($copyFormDataPayload !== '')
                            <button type="button" id="copyFormDataBtn" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-copy mr-1"></i> Copy Form Data
                            </button>
                        @endif
                        <a href="{{ route('services.submissions.pdf', [$service->slug, $submission->id]) }}"
                           class="btn btn-sm btn-outline-danger">
                            <i class="fa fa-file-pdf mr-1"></i> Download PDF
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if ($copyFormDataPayload !== '')
                        <textarea id="copyFormDataText" class="sr-only" aria-hidden="true" tabindex="-1" readonly>{{ $copyFormDataPayload }}</textarea>
                    @endif
                    @forelse ($submission->form_data ?? [] as $entry)
                        @php
                            $type = $entry['type'] ?? 'text';
                            $val = $entry['value'] ?? null;
                        @endphp
                        <div class="field-value-card">
                            <div class="small text-muted mb-1">
                                {{ $entry['label'] ?? 'Field' }}
                                <span class="badge badge-secondary ml-1">{{ strtoupper($type) }}</span>
                            </div>

                            @if ($type === 'image')
                                @if ($val)
                                    <div class="mt-2">
                                        @include('services._file-preview', [
                                            'path' => $val,
                                            'maxHeight' => '300px',
                                        ])
                                    </div>
                                @else
                                    <span class="text-muted">No image uploaded</span>
                                @endif
                            @elseif ($type === 'file')
                                @if ($val)
                                    <div class="mt-2">
                                        @include('services._file-preview', [
                                            'path' => $val,
                                            'ext' => $entry['extension'] ?? pathinfo($val, PATHINFO_EXTENSION),
                                            'maxHeight' => '260px',
                                        ])
                                    </div>
                                @else
                                    <span class="text-muted">No file uploaded</span>
                                @endif
                            @elseif (is_array($val))
                                @if (count($val))
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        @foreach ($val as $item)
                                            <span class="badge badge-primary px-2 py-1">{{ $item }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">None selected</span>
                                @endif
                            @else
                                <div class="text-dark" style="white-space: pre-wrap;">{{ $val !== null && $val !== '' ? $val : '-' }}</div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No form fields stored.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    @include('services._copy-form-data-script')
@endsection
