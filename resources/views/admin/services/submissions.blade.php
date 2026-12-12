@extends('layouts.app')

@section('page-title', $service->name . ' Submissions - ')

@section('css')
<style>
    .table-dark-custom td, .table-dark-custom th {
        border-color: rgba(255, 255, 255, 0.1) !important;
        vertical-align: middle !important;
    }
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
</style>
@endsection

@section('main-content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div class="d-flex align-items-center" style="gap: 12px;">
                @if ($service->icon_path)
                    <img src="{{ asset('storage/' . $service->icon_path) }}"
                         alt="{{ $service->name }}"
                         style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15);">
                @endif
                <div>
                    <h3 class="mb-0 text-white">{{ $service->name }} — Submissions &amp; Results</h3>
                    <p class="text-muted mb-0">
                        {{ $service->tagline ?: 'Manage user submissions, review data, and post results.' }}
                        &middot; Fee: <strong class="text-info">{{ number_format($service->price, 2) }} TK</strong>
                        &middot;
                        <span class="badge {{ $service->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $service->is_active ? 'Active' : 'Disabled' }}
                        </span>
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap" style="gap: 8px;">
                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-edit mr-1"></i> Edit Service
                </a>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fa fa-arrow-left mr-1"></i> All Services
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.services.submissions', $service->id) }}" class="row align-items-end mb-3">
            <div class="col-md-6 mb-2">
                <label class="form-label text-light">Search</label>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Search by submission ID, user name, email, mobile, or admin note...">
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label text-light">Status</label>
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
                    <a href="{{ route('admin.services.submissions', $service->id) }}" class="btn btn-outline-light">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>#ID</th>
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
                            <td><strong>#{{ $submission->id }}</strong></td>
                            <td>
                                <div class="font-weight-bold text-white">{{ $submission->user->name ?? 'Deleted User' }}</div>
                                <small class="text-muted d-block">{{ $submission->user->email ?? '' }}</small>
                                @if (!empty($submission->user->mobile))
                                    <small class="text-muted">{{ $submission->user->mobile }}</small>
                                @endif
                            </td>
                            <td style="max-width: 300px;">
                                @php $entries = collect($submission->form_data ?? [])->take(3); @endphp
                                @foreach ($entries as $entry)
                                    <div class="mb-1 small">
                                        <span class="text-muted">{{ $entry['label'] ?? 'Field' }}:</span>
                                        @if (($entry['type'] ?? '') === 'image' && !empty($entry['value']))
                                            <a href="{{ asset('storage/' . $entry['value']) }}" target="_blank" class="ml-1">
                                                <img src="{{ asset('storage/' . $entry['value']) }}"
                                                     alt="Image"
                                                     style="width: 32px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid rgba(255,255,255,0.2);">
                                            </a>
                                        @elseif (($entry['type'] ?? '') === 'file' && !empty($entry['value']))
                                            <a href="{{ asset('storage/' . $entry['value']) }}" target="_blank" class="badge badge-info ml-1">
                                                <i class="fa fa-file mr-1"></i>{{ $entry['original_name'] ?? 'File' }}
                                            </a>
                                        @elseif (is_array($entry['value'] ?? null))
                                            <span class="text-white">{{ implode(', ', $entry['value']) ?: '-' }}</span>
                                        @else
                                            <span class="text-white">{{ \Illuminate\Support\Str::limit((string) ($entry['value'] ?? '-'), 45) }}</span>
                                        @endif
                                    </div>
                                @endforeach
                                @if (count($submission->form_data ?? []) > 3)
                                    <small class="text-info">+ {{ count($submission->form_data) - 3 }} more field(s)</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ number_format($submission->amount_charged, 2) }} TK</span>
                            </td>
                            <td>
                                <span class="badge {{ $submission->statusBadgeClass() }}">{{ $submission->status }}</span>
                            </td>
                            <td style="max-width: 220px;">
                                @if ($submission->admin_note)
                                    <div class="small text-light">{{ \Illuminate\Support\Str::limit($submission->admin_note, 60) }}</div>
                                @else
                                    <span class="small text-muted">No note yet</span>
                                @endif
                                @if ($submission->result_file_path)
                                    <a href="{{ asset('storage/' . $submission->result_file_path) }}"
                                       target="_blank"
                                       class="badge badge-success mt-1">
                                        <i class="fa fa-download mr-1"></i>{{ $submission->result_file_name ?? 'Result File' }}
                                    </a>
                                @endif
                            </td>
                            <td>
                                <small class="text-light">{{ $submission->created_at->format('d M, Y h:i A') }}</small>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap" style="gap: 6px;">
                                    <a href="{{ route('admin.services.submissions.show', [$service->id, $submission->id]) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye mr-1"></i> Check / Result
                                    </a>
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
                Are you sure you want to delete submission <strong id="deleteSubmissionLabel"></strong>? Any uploaded files for this submission will also be removed.
            </div>
            <div class="modal-footer border-secondary">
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
</script>
@endsection
