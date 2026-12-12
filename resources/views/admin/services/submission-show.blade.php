@extends('layouts.app')

@section('page-title', 'Submission #' . $submission->id . ' - ')

@section('css')
<style>
    .form-control option {
        background: #191E3A;
        color: #ffffff;
    }
    .form-control {
        color: #e2e8f0;
    }
    .form-control::placeholder {
        color: #8a94ad;
    }
    .field-value-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 14px 16px;
        margin-bottom: 12px;
    }
</style>
@endsection

@section('main-content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
    <div>
        <h3 class="mb-0 text-white">{{ $service->name }} — Submission #{{ $submission->id }}</h3>
        <small class="text-muted">Submitted on {{ $submission->created_at->format('d M, Y h:i A') }}</small>
    </div>
    <div class="d-flex" style="gap: 8px;">
        <a href="{{ route('admin.services.submissions', $service->id) }}" class="btn btn-outline-light btn-sm">
            <i class="fa fa-arrow-left mr-1"></i> Back to Results
        </a>
        <button type="button"
                class="btn btn-danger btn-sm"
                data-toggle="modal"
                data-target="#deleteSubmissionModal">
            <i class="fa fa-trash mr-1"></i> Delete
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 text-white"><i class="fa fa-file-alt mr-2"></i>Submitted Form Data</h5>
            </div>
            <div class="card-body p-4">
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
                                    <a href="{{ asset('storage/' . $val) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $val) }}"
                                             alt="{{ $entry['label'] ?? 'Uploaded Image' }}"
                                             style="max-width: 100%; max-height: 320px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2);">
                                    </a>
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/' . $val) }}" download="{{ $entry['original_name'] ?? basename($val) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fa fa-download mr-1"></i> Download Image ({{ $entry['original_name'] ?? basename($val) }})
                                        </a>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted">No image uploaded</span>
                            @endif
                        @elseif ($type === 'file')
                            @if ($val)
                                @php
                                    $ext = strtolower($entry['extension'] ?? pathinfo($val, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                @endphp
                                @if ($isImage)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $val) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $val) }}"
                                                 alt="{{ $entry['original_name'] ?? 'Image' }}"
                                                 style="max-width: 100%; max-height: 260px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2);">
                                        </a>
                                    </div>
                                @endif
                                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                                    <a href="{{ asset('storage/' . $val) }}" target="_blank" class="btn btn-sm btn-outline-light">
                                        <i class="fa fa-external-link-alt mr-1"></i> Open {{ $entry['original_name'] ?? basename($val) }}
                                    </a>
                                    <a href="{{ asset('storage/' . $val) }}" download="{{ $entry['original_name'] ?? basename($val) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fa fa-download mr-1"></i> Download
                                    </a>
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
                            <div class="text-white" style="white-space: pre-wrap;">{{ $val !== null && $val !== '' ? $val : '-' }}</div>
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
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 text-white"><i class="fa fa-user mr-2"></i>Applicant &amp; Payment Info</h5>
            </div>
            <div class="card-body p-4">
                <p class="mb-2"><strong>Name:</strong> {{ $submission->user->name ?? 'Deleted User' }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $submission->user->email ?? '-' }}</p>
                <p class="mb-2"><strong>Mobile:</strong> {{ $submission->user->mobile ?? '-' }}</p>
                <p class="mb-2"><strong>Amount Charged:</strong> <span class="badge badge-info">{{ number_format($submission->amount_charged, 2) }} TK</span></p>
                <p class="mb-0"><strong>Current Status:</strong> <span class="badge {{ $submission->statusBadgeClass() }}">{{ $submission->status }}</span></p>
                @if ($submission->reviewer)
                    <p class="mb-0 mt-2 small text-muted">
                        Last updated by {{ $submission->reviewer->name }} on {{ optional($submission->reviewed_at)->format('d M, Y h:i A') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 text-white"><i class="fa fa-check-circle mr-2"></i>Review &amp; Submit Result</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.services.submissions.update', [$service->id, $submission->id]) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label text-light">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected(old('status', $submission->status) === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Result / Admin Note (Visible to User)</label>
                        <textarea name="admin_note"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter verification result, remarks, or instructions for the user...">{{ old('admin_note', $submission->admin_note) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Attach Result File (Optional, Max 5MB)</label>
                        <input type="file"
                               name="result_file"
                               id="resultFileInput"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx">
                        <small class="text-muted">Supports Image, PDF, Word, or Excel (max 5MB).</small>
                        <div id="resultFileError" class="text-danger small mt-1" style="display:none;"></div>
                        <div id="resultImagePreviewWrap" class="mt-2" style="display:none;">
                            <img id="resultImagePreview" src="" alt="Preview" style="max-height: 150px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2);">
                        </div>

                        @if ($submission->result_file_path)
                            <div class="mt-2 p-2 rounded border border-secondary">
                                <div class="small text-light mb-1">
                                    Current Result File:
                                    <a href="{{ asset('storage/' . $submission->result_file_path) }}" target="_blank" class="text-info">
                                        {{ $submission->result_file_name ?? basename($submission->result_file_path) }}
                                    </a>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_result_file" value="1" id="removeResultFile">
                                    <label class="form-check-label text-warning small" for="removeResultFile">Remove existing result file</label>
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
        <div class="modal-content text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white" id="deleteSubmissionModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Delete Submission
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete submission <strong>#{{ $submission->id }}</strong>? This action cannot be undone.
            </div>
            <div class="modal-footer border-secondary">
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
</script>
@endsection
