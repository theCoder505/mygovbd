@extends('layouts.app')

@section('page-title', 'Dynamic Services - ')

@section('css')
<style>
    .service-icon-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.05);
    }
    .service-icon-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(89, 105, 255, 0.2);
        color: #8ea0ff;
        border: 1px solid rgba(89, 105, 255, 0.35);
    }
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
            <div>
                <h3 class="mb-1 text-white">Dynamic Services</h3>
                <p class="text-muted mb-0">
                    Create Google-Form-style services, manage fields, pricing, status, and user submissions.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @if ($totalServices > 0)
                    @if ($activeServices > 0)
                        <button type="button"
                                class="btn btn-outline-warning btn-sm"
                                data-toggle="modal"
                                data-target="#toggleAllModal"
                                data-action="disable">
                            <i class="fa fa-ban mr-1"></i> Disable All Services
                        </button>
                    @endif
                    @if ($activeServices < $totalServices)
                        <form action="{{ route('admin.services.toggle-all') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="action" value="enable">
                            <button type="submit" class="btn btn-outline-success btn-sm">
                                <i class="fa fa-check-circle mr-1"></i> Enable All Services
                            </button>
                        </form>
                    @endif
                @endif
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Create New Service
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: rgba(89, 105, 255, 0.15); border: 1px solid rgba(89, 105, 255, 0.3);">
                    <div class="small text-muted">Total Services</div>
                    <h4 class="mb-0 text-white">{{ $totalServices }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: rgba(46, 197, 81, 0.15); border: 1px solid rgba(46, 197, 81, 0.3);">
                    <div class="small text-muted">Active Services</div>
                    <h4 class="mb-0 text-success">{{ $activeServices }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: rgba(239, 23, 44, 0.15); border: 1px solid rgba(239, 23, 44, 0.3);">
                    <div class="small text-muted">Disabled Services</div>
                    <h4 class="mb-0 text-danger">{{ $totalServices - $activeServices }}</h4>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.services.index') }}" class="row align-items-end mb-3">
            <div class="col-md-6 mb-2">
                <label class="form-label text-light">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by service name or tagline...">
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label text-light">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="disabled" @selected($status === 'disabled')>Disabled</option>
                </select>
            </div>
            <div class="col-md-3 mb-2 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if ($search !== '' || $status)
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-light">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>#SL</th>
                        <th>Service</th>
                        <th>Price (TK)</th>
                        <th>Fields</th>
                        <th>Submissions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $services->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center" style="gap: 12px;">
                                    @if ($service->icon_path)
                                        <img src="{{ asset('storage/' . $service->icon_path) }}"
                                             alt="{{ $service->name }}"
                                             class="service-icon-thumb">
                                    @else
                                        <span class="service-icon-placeholder">
                                            <i class="fa fa-layer-group"></i>
                                        </span>
                                    @endif
                                    <div>
                                        <div class="font-weight-bold text-white">{{ $service->name }}</div>
                                        @if ($service->tagline)
                                            <small class="text-muted">{{ $service->tagline }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-info px-2 py-1">
                                    {{ number_format($service->price, 2) }} TK
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-secondary px-2 py-1">{{ $service->fields_count }} fields</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.services.submissions', $service->id) }}"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fa fa-inbox mr-1"></i>
                                    {{ $service->submissions_count }} Results
                                    @if ($service->pending_submissions_count > 0)
                                        <span class="badge badge-warning ml-1">{{ $service->pending_submissions_count }} Pending</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $service->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $service->is_active ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap" style="gap: 6px;">
                                    <a href="{{ route('services.show', $service->slug) }}"
                                       class="btn btn-sm btn-outline-light"
                                       title="Preview User Form">
                                        <i class="fa fa-external-link-alt"></i> Form
                                    </a>
                                    <a href="{{ route('admin.services.edit', $service->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.services.toggle-status', $service->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm {{ $service->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                            {{ $service->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                    <button type="button"
                                            class="btn btn-sm btn-danger btn-delete-service"
                                            data-toggle="modal"
                                            data-target="#deleteServiceModal"
                                            data-url="{{ route('admin.services.destroy', $service->id) }}"
                                            data-name="{{ $service->name }}"
                                            data-submissions="{{ $service->submissions_count }}">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                No dynamic services created yet. Click <strong>Create New Service</strong> to build your first form!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
            <small class="text-muted">
                Showing {{ $services->firstItem() ?? 0 }} to {{ $services->lastItem() ?? 0 }} of {{ $services->total() }} services
            </small>
            {{ $services->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Delete Service Confirmation Modal -->
<div class="modal fade" id="deleteServiceModal" tabindex="-1" role="dialog" aria-labelledby="deleteServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white" id="deleteServiceModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Delete Service
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to permanently delete service <strong id="deleteServiceName"></strong>?</p>
                <p class="text-warning small mb-0" id="deleteServiceWarning"></p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteServiceForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete Service</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Disable All Confirmation Modal -->
<div class="modal fade" id="toggleAllModal" tabindex="-1" role="dialog" aria-labelledby="toggleAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white" id="toggleAllModalLabel">Disable All Services</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to mark <strong>all services</strong> as disabled? Users will not be able to submit any service until re-enabled.
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.services.toggle-all') }}" method="POST">
                    @csrf
                    <input type="hidden" name="action" value="disable">
                    <button type="submit" class="btn btn-warning">Yes, Disable All</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).on('click', '.btn-delete-service', function () {
        const url = $(this).data('url');
        const name = $(this).data('name');
        const submissions = parseInt($(this).data('submissions'), 10) || 0;

        $('#deleteServiceForm').attr('action', url);
        $('#deleteServiceName').text('"' + name + '"');
        if (submissions > 0) {
            $('#deleteServiceWarning').text('Warning: This will also delete ' + submissions + ' user submission(s) and their uploaded files.');
        } else {
            $('#deleteServiceWarning').text('All configured form fields for this service will also be deleted.');
        }
    });
</script>
@endsection
