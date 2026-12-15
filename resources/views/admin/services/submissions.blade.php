@extends('layouts.app')

@section('page-title', $service->name . ' Submissions')

@section('css')
@include('services._light-theme')
@endsection

@section('main-content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div class="d-flex align-items-center" style="gap: 12px;">
                @if ($service->icon_path)
                    <img src="{{ service_media_url($service->icon_path) }}"
                         alt="{{ $service->name }}"
                         style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded"
                          style="width: 48px; height: 48px; background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; font-size: 20px;">
                        <i class="{{ $service->resolvedIconClass() }}"></i>
                    </span>
                @endif
                <div>
                    <h3 class="mb-0 text-dark">{{ $service->name }} — Submissions &amp; Results</h3>
                    <p class="text-muted mb-0">
                        {{ $service->tagline ?: 'Manage user submissions, review data, and post results.' }}
                        &middot; Fee: <strong class="text-primary">{{ number_format($service->price, 2) }} TK</strong>
                        &middot;
                        <span class="badge {{ $service->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $service->is_active ? 'Active' : 'Disabled' }}
                        </span>
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-edit mr-1"></i> Edit Service
                </a>
                <form action="{{ route('admin.services.toggle-status', $service->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="btn btn-sm {{ $service->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                        <i class="fa {{ $service->is_active ? 'fa-ban' : 'fa-check-circle' }} mr-1"></i>
                        {{ $service->is_active ? 'Disable Service' : 'Enable Service' }}
                    </button>
                </form>
                <button type="button"
                        class="btn btn-danger btn-sm"
                        data-toggle="modal"
                        data-target="#deleteServiceModal">
                    <i class="fa fa-trash mr-1"></i> Delete Service
                </button>
                <a href="{{ $service->service_group_id ? route('admin.service-groups.show', $service->service_group_id) : route('admin.service-groups.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left mr-1"></i> {{ $service->service_group_id ? 'Back to Group' : 'Manage Groups' }}
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.services.submissions', $service->id) }}" class="row align-items-end mb-3">
            <div class="col-md-6 mb-2">
                <label class="form-label text-dark">Search</label>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Search by submission ID, user name, email, mobile, or admin note...">
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label text-dark">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if ($search !== '' || $status)
                    <a href="{{ route('admin.services.submissions', $service->id) }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @if ($submissions->count() > 0)
            <div class="d-flex flex-wrap justify-content-between align-items-center p-2 px-3 mb-3 rounded light-surface" style="gap: 10px;">
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" id="selectAllSubmissionsToolbar">
                        <label class="form-check-label text-dark small font-weight-bold" for="selectAllSubmissionsToolbar">
                            Select All
                        </label>
                    </div>
                    <span class="badge badge-secondary" id="selectedSubmissionsCount">0 selected</span>
                </div>
                <form id="bulkCompleteForm" action="{{ route('admin.services.submissions.bulk-complete', $service->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <div id="bulkCompleteInputs"></div>
                    <button type="submit" id="bulkCompleteBtn" class="btn btn-sm btn-success" disabled>
                        <i class="fa fa-check-double mr-1"></i> Mark Selected Completed
                    </button>
                </form>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-light-custom">
                <thead>
                    <tr>
                        <th style="width: 40px;" class="text-center">
                            <input type="checkbox" id="selectAllSubmissions" aria-label="Select all submissions">
                        </th>
                        <th>Applicant</th>
                        <th>Submitted Data Preview</th>
                        <th>Charged</th>
                        <th>Status</th>
                        <th>Result / Admin Note</th>
                        <th>Submitted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($submissions as $submission)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox"
                                       class="submission-select-checkbox"
                                       value="{{ $submission->id }}"
                                       aria-label="Select submission #{{ $submission->id }}">
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $submission->user->name ?? 'Deleted User' }}</div>
                                @if ($submission->user?->mobile)
                                    <small class="text-muted">{{ $submission->user->mobile }}</small>
                                @endif
                            </td>
                            <td style="max-width: 300px;">
                                @php $entries = collect($submission->form_data ?? [])->take(3); @endphp
                                @foreach ($entries as $entry)
                                    <div class="mb-1 small">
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
                                            <span class="text-dark">{{ implode(', ', $entry['value']) ?: '-' }}</span>
                                        @else
                                            <span class="text-dark">{{ \Illuminate\Support\Str::limit((string) ($entry['value'] ?? '-'), 45) }}</span>
                                        @endif
                                    </div>
                                @endforeach
                                @if (count($submission->form_data ?? []) > 3)
                                    <small class="text-primary">+ {{ count($submission->form_data) - 3 }} more field(s)</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ number_format($submission->amount_charged, 2) }} TK</span>
                            </td>
                            <td>
                                <span class="badge {{ $submission->statusBadgeClass() }}">{{ $submission->status }}</span>
                                @if ($submission->refunded_at)
                                    <span class="badge badge-info d-block mt-1">Refunded</span>
                                @endif
                            </td>
                            <td style="max-width: 220px;">
                                @if ($submission->admin_note)
                                    <div class="small text-dark">{{ \Illuminate\Support\Str::limit($submission->admin_note, 60) }}</div>
                                @else
                                    <span class="small text-muted">No note yet</span>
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
                            <td>
                                <small class="text-dark">{{ $submission->created_at->format('d M, Y h:i A') }}</small>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap" style="gap: 6px;">
                                    <a href="{{ route('admin.services.submissions.show', [$service->id, $submission->id]) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye mr-1"></i> Check / Result
                                    </a>
                                    @if ($submission->status !== 'Cancelled')
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning btn-cancel-submission"
                                                data-toggle="modal"
                                                data-target="#cancelSubmissionModal"
                                                data-url="{{ route('admin.services.submissions.cancel', [$service->id, $submission->id]) }}"
                                                data-id="{{ $submission->id }}"
                                                data-user="{{ $submission->user->name ?? 'User' }}"
                                                data-amount="{{ number_format((float) $submission->amount_charged, 2) }}">
                                            <i class="fa fa-ban mr-1"></i> Cancel
                                        </button>
                                    @endif
                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-submission"
                                            data-toggle="modal"
                                            data-target="#deleteSubmissionModal"
                                            data-url="{{ route('admin.services.submissions.destroy', [$service->id, $submission->id]) }}"
                                            data-id="{{ $submission->id }}"
                                            data-user="{{ $submission->user->name ?? 'User' }}">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                No submissions found for this service yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
            <small class="text-muted">
                Showing {{ $submissions->firstItem() ?? 0 }} to {{ $submissions->lastItem() ?? 0 }} of {{ $submissions->total() }} submissions
            </small>
            {{ $submissions->links('pagination::bootstrap-5') }}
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
                Are you sure you want to delete submission? Any uploaded files, notifications, and unrefunded ordered fee will also be handled/removed.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteSubmissionForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete Submission</button>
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
                Are you sure you want to cancel the result?
                <p class="text-muted small mb-0 mt-2" id="cancelSubmissionRefundNote"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <form id="cancelSubmissionForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning">Yes, Cancel &amp; Refund</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Service Confirmation Modal -->
<div class="modal fade" id="deleteServiceModal" tabindex="-1" role="dialog" aria-labelledby="deleteServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="deleteServiceModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Delete Service
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to delete service <strong>"{{ $service->name }}"</strong>?</p>
                <p class="text-muted small mb-0">
                    The service and its form fields will be removed. Existing submissions, notifications, and user wallet balances will remain intact.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.services.destroy', $service->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete Service</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).on('click', '.btn-delete-submission', function () {
        const url = $(this).data('url');
        const id = $(this).data('id');
        const user = $(this).data('user');
        $('#deleteSubmissionForm').attr('action', url);
        $('#deleteSubmissionLabel').text('#' + id + ' (' + user + ')');
    });

    $(document).on('click', '.btn-cancel-submission', function () {
        const url = $(this).data('url');
        const id = $(this).data('id');
        const user = $(this).data('user');
        const amount = parseFloat($(this).data('amount')) || 0;
        $('#cancelSubmissionForm').attr('action', url);
        $('#cancelSubmissionLabel').text('#' + id + ' (' + user + ')');
        if (amount > 0) {
            $('#cancelSubmissionRefundNote').text('The ordered fee of ' + amount.toFixed(2) + ' TK will be returned to the user wallet.');
        } else {
            $('#cancelSubmissionRefundNote').text('No fee was charged for this submission.');
        }
    });

    (function () {
        const selectAllHead = document.getElementById('selectAllSubmissions');
        const selectAllToolbar = document.getElementById('selectAllSubmissionsToolbar');
        const checkboxes = Array.from(document.querySelectorAll('.submission-select-checkbox'));
        const countLabel = document.getElementById('selectedSubmissionsCount');
        const bulkBtn = document.getElementById('bulkCompleteBtn');
        const bulkForm = document.getElementById('bulkCompleteForm');
        const inputsWrap = document.getElementById('bulkCompleteInputs');

        if (!bulkForm || !bulkBtn || !inputsWrap) {
            return;
        }

        function syncSelectionUi() {
            const selected = checkboxes.filter(cb => cb.checked);
            const allChecked = checkboxes.length > 0 && selected.length === checkboxes.length;

            if (countLabel) {
                countLabel.textContent = selected.length + ' selected';
            }
            bulkBtn.disabled = selected.length === 0;
            if (selectAllHead) selectAllHead.checked = allChecked;
            if (selectAllToolbar) selectAllToolbar.checked = allChecked;
        }

        function toggleAll(checked) {
            checkboxes.forEach(cb => {
                cb.checked = checked;
            });
            syncSelectionUi();
        }

        if (selectAllHead) {
            selectAllHead.addEventListener('change', function () {
                toggleAll(selectAllHead.checked);
            });
        }
        if (selectAllToolbar) {
            selectAllToolbar.addEventListener('change', function () {
                toggleAll(selectAllToolbar.checked);
            });
        }
        checkboxes.forEach(cb => {
            cb.addEventListener('change', syncSelectionUi);
        });

        bulkForm.addEventListener('submit', function () {
            inputsWrap.innerHTML = '';
            checkboxes.filter(cb => cb.checked).forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'submission_ids[]';
                input.value = cb.value;
                inputsWrap.appendChild(input);
            });
        });

        syncSelectionUi();
    })();
</script>
@endsection
