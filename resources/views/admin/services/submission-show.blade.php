@extends('layouts.app')

@section('page-title', $service->name)

@section('css')
@include('services._light-theme')
<style>
    .field-value-card {
        background: #f8fafc;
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
    <div>
        <h3 class="mb-0 text-dark">{{ $service->name }}</h3>
        <small class="text-muted">Submitted on {{ $submission->created_at->format('d M, Y h:i A') }}</small>
    </div>
    <div class="d-flex flex-wrap" style="gap: 8px;">
        <a href="{{ route('admin.services.submissions', $service->id) }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left mr-1"></i> Back to Results
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="fa fa-bell mr-1"></i> Notifications
        </a>
        @if ($submission->status !== 'Cancelled')
            <button type="button"
                    class="btn btn-warning btn-sm"
                    data-toggle="modal"
                    data-target="#cancelSubmissionModal">
                <i class="fa fa-ban mr-1"></i> Cancel Result
            </button>
        @endif
        <button type="button"
                class="btn btn-danger btn-sm"
                data-toggle="modal"
                data-target="#deleteSubmissionModal">
            <i class="fa fa-trash mr-1"></i> Delete
        </button>
    </div>
</div>

@if ($errors->any())
    <div class="text-danger small mb-3">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-7 mb-4">
        @php
            $copyLines = [];
            foreach ($submission->form_data ?? [] as $entry) {
                $copyLabel = $entry['label'] ?? 'Field';
                $copyType = $entry['type'] ?? 'text';
                $copyVal = $entry['value'] ?? null;

                if (in_array($copyType, ['image', 'file'], true)) {
                    $formattedVal = $copyVal ? service_media_url($copyVal) : '-';
                } elseif (is_array($copyVal)) {
                    $formattedVal = count($copyVal) ? implode(', ', $copyVal) : '-';
                } else {
                    $formattedVal = ($copyVal !== null && $copyVal !== '') ? (string) $copyVal : '-';
                }

                $copyLines[] = "{$copyLabel}: {$formattedVal}";
            }
            $copyFormDataPayload = implode("\n", $copyLines);
        @endphp
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark"><i class="fa fa-file-alt text-primary mr-2"></i>Submitted Form Data</h5>
                @if (!empty($copyLines))
                    <button type="button" id="copyFormDataBtn" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-copy mr-1"></i> Copy Form Data
                    </button>
                @endif
            </div>
            <div class="card-body p-4">
                @if (!empty($copyLines))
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
                                        'maxHeight' => '320px',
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
                            <div class="text-dark font-weight-medium" style="white-space: pre-wrap;">{{ $val !== null && $val !== '' ? $val : '-' }}</div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">No form fields stored.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header">
                <h5 class="mb-0 text-dark"><i class="fa fa-user text-primary mr-2"></i>Applicant &amp; Payment Info</h5>
            </div>
            <div class="card-body p-4 text-dark">
                <p class="mb-2"><strong>Name:</strong> {{ $submission->user->name ?? 'Deleted User' }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $submission->user->email ?? '-' }}</p>
                <p class="mb-2"><strong>Mobile:</strong> {{ $submission->user->mobile ?? '-' }}</p>
                <p class="mb-2"><strong>Amount Charged:</strong> <span class="badge badge-info">{{ number_format($submission->amount_charged, 2) }} TK</span></p>
                <p class="mb-0">
                    <strong>Current Status:</strong>
                    <span class="badge {{ $submission->statusBadgeClass() }}">{{ $submission->status }}</span>
                    @if ($submission->refunded_at)
                        <span class="badge badge-info ml-1">Refunded</span>
                    @endif
                </p>
                @if ($submission->reviewer)
                    <p class="mb-0 mt-2 small text-muted">
                        Last updated by {{ $submission->reviewer->name }} on {{ optional($submission->reviewed_at)->format('d M, Y h:i A') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header">
                <h5 class="mb-0 text-dark"><i class="fa fa-check-circle text-success mr-2"></i>Review &amp; Submit Result</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.services.submissions.update', [$service->id, $submission->id]) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @php
                        $defaultFormStatus = in_array($submission->status, ['Pending', 'In Review'], true)
                            ? 'Completed'
                            : $submission->status;
                    @endphp
                    <div class="mb-3">
                        <label class="form-label text-dark">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected(old('status', $defaultFormStatus) === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark">Result / Admin Note (Visible to User)</label>
                        <textarea name="admin_note"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter verification result, remarks, or instructions for the user...">{{ old('admin_note', $submission->admin_note) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark">Attach Result File (Optional, Max 5MB)</label>
                        <input type="file"
                               name="result_file"
                               id="resultFileInput"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx">
                        <small class="text-muted">Supports Image, PDF, Word, or Excel (max 5MB).</small>
                        <div id="resultFileError" class="text-danger small mt-1" style="display:none;"></div>
                        <div id="resultImagePreviewWrap" class="mt-2" style="display:none;">
                            <img id="resultImagePreview" src="" alt="Preview" style="max-height: 150px; border-radius: 6px; border: 1px solid #cbd5e1;">
                        </div>

                        @if ($submission->result_file_path)
                            <div class="mt-2 p-2 rounded light-surface">
                                <div class="small text-muted mb-2">Current Result File</div>
                                <div class="mb-2">
                                    @include('services._file-preview', [
                                        'path' => $submission->result_file_path,
                                        'ext' => pathinfo($submission->result_file_name ?: $submission->result_file_path, PATHINFO_EXTENSION),
                                        'maxHeight' => '180px',
                                    ])
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_result_file" value="1" id="removeResultFile">
                                    <label class="form-check-label text-danger small" for="removeResultFile">Remove existing result file</label>
                                </div>
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fa fa-save mr-1"></i> Save &amp; Update Result
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Submission Confirmation Modal -->
<div class="modal fade" id="deleteSubmissionModal" tabindex="-1" role="dialog" aria-labelledby="deleteSubmissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="deleteSubmissionModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Delete Submission
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this submission? Any uploaded files, notifications, and unrefunded ordered fee will also be handled/removed.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.services.submissions.destroy', [$service->id, $submission->id]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Result Confirmation Modal -->
<div class="modal fade" id="cancelSubmissionModal" tabindex="-1" role="dialog" aria-labelledby="cancelSubmissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="cancelSubmissionModalLabel">
                    <i class="fa fa-ban text-warning mr-2"></i>Confirm Cancel Result
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to cancel this result?
                @if ((float) $submission->amount_charged > 0 && is_null($submission->refunded_at))
                    <p class="text-muted small mb-0 mt-2">
                        The ordered fee of <strong>{{ number_format((float) $submission->amount_charged, 2) }} TK</strong> will be returned to the user wallet.
                    </p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <form method="POST" action="{{ route('admin.services.submissions.cancel', [$service->id, $submission->id]) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning">Yes, Cancel &amp; Refund</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    const resultFileInput = document.getElementById('resultFileInput');
    const resultFileError = document.getElementById('resultFileError');
    const resultImagePreviewWrap = document.getElementById('resultImagePreviewWrap');
    const resultImagePreview = document.getElementById('resultImagePreview');

    if (resultFileInput) {
        resultFileInput.addEventListener('change', function () {
            resultFileError.style.display = 'none';
            resultImagePreviewWrap.style.display = 'none';
            const file = this.files && this.files[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                resultFileError.textContent = 'Result file must not exceed 5MB.';
                resultFileError.style.display = 'block';
                this.value = '';
                return;
            }

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    resultImagePreview.src = e.target.result;
                    resultImagePreviewWrap.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    (function () {
        const copyBtn = document.getElementById('copyFormDataBtn');
        const copySource = document.getElementById('copyFormDataText');
        if (!copyBtn || !copySource) {
            return;
        }

        const originalHtml = copyBtn.innerHTML;
        let resetTimer = null;

        function showCopiedFeedback() {
            copyBtn.innerHTML = '<i class="fa fa-check mr-1"></i> Copied!';
            copyBtn.classList.remove('btn-outline-primary');
            copyBtn.classList.add('btn-success');
            if (resetTimer) clearTimeout(resetTimer);
            resetTimer = setTimeout(function () {
                copyBtn.innerHTML = originalHtml;
                copyBtn.classList.remove('btn-success');
                copyBtn.classList.add('btn-outline-primary');
            }, 2000);
        }

        function fallbackCopy(text) {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.setAttribute('readonly', '');
            temp.style.position = 'fixed';
            temp.style.left = '-9999px';
            document.body.appendChild(temp);
            temp.select();
            try {
                document.execCommand('copy');
                showCopiedFeedback();
            } finally {
                document.body.removeChild(temp);
            }
        }

        copyBtn.addEventListener('click', function () {
            const text = copySource.value;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(showCopiedFeedback).catch(function () {
                    fallbackCopy(text);
                });
            } else {
                fallbackCopy(text);
            }
        });
    })();
</script>
@endsection
