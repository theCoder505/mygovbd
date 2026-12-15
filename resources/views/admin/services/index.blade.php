@extends('layouts.app')

@section('page-title', 'Dynamic Services')

@section('css')
@include('services._light-theme')
<style>
    .service-icon-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
    }
    .service-icon-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
    }
    .service-drag-row {
        transition: background-color 0.15s ease, opacity 0.15s ease;
    }
    .service-drag-row.is-dragging {
        opacity: 0.45;
        background-color: #eef2ff !important;
    }
    .service-drag-row.drag-over-row {
        box-shadow: inset 0 2px 0 0 #4f46e5;
    }
    .drag-handle {
        cursor: grab;
        color: #64748b;
        padding: 4px 6px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .drag-handle:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }
    .drag-handle:active {
        cursor: grabbing;
    }
</style>
@endsection

@section('main-content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div>
                <h3 class="mb-1 text-dark">Dynamic Services</h3>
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
                <div class="p-3 rounded" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                    <div class="small text-muted">Total Services</div>
                    <h4 class="mb-0 text-dark">{{ $totalServices }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                    <div class="small text-muted">Active Services</div>
                    <h4 class="mb-0 text-success">{{ $activeServices }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #fef2f2; border: 1px solid #fecaca;">
                    <div class="small text-muted">Disabled Services</div>
                    <h4 class="mb-0 text-danger">{{ $totalServices - $activeServices }}</h4>
                </div>
            </div>
        </div>

        <div class="p-3 rounded mb-4 light-surface" id="serviceGroupsPanel">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                <div>
                    <h5 class="mb-0 text-dark"><i class="fas fa-folder-open text-primary mr-2"></i>Service Groups</h5>
                    <small class="text-muted">Create groups, rename them anytime, and organize services in both admin &amp; user views.</small>
                </div>
                <form action="{{ route('admin.service-groups.store') }}" method="POST" class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    @csrf
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control form-control-sm"
                           style="min-width: 220px;"
                           placeholder="New group name (e.g. NID Services)"
                           required>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa fa-plus mr-1"></i> Create Group
                    </button>
                </form>
            </div>

            @if (isset($serviceGroups) && $serviceGroups->count() > 0)
                <div class="d-flex flex-column" style="gap: 8px;">
                    @foreach ($serviceGroups as $group)
                        <div class="d-flex flex-wrap justify-content-between align-items-center p-2 px-3 rounded bg-white"
                             style="border: 1px solid #e2e8f0; gap: 10px;">
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px; flex: 1; min-width: 220px;">
                                <div class="group-name-display d-flex align-items-center flex-wrap" id="groupDisplay{{ $group->id }}" style="gap: 8px;">
                                    <i class="fas fa-folder text-primary"></i>
                                    <span class="font-weight-bold text-dark">{{ $group->name }}</span>
                                    <span class="badge badge-secondary">{{ $group->services_count }} {{ \Illuminate\Support\Str::plural('service', $group->services_count) }}</span>
                                    <button type="button"
                                            class="btn btn-xs btn-outline-secondary py-0 px-2 btn-toggle-group-edit"
                                            data-group-id="{{ $group->id }}"
                                            title="Rename group">
                                        <i class="fa fa-pen" style="font-size: 11px;"></i> Rename
                                    </button>
                                </div>

                                <form action="{{ route('admin.service-groups.update', $group->id) }}"
                                      method="POST"
                                      class="group-name-edit-form align-items-center"
                                      id="groupEditForm{{ $group->id }}"
                                      style="display: none; gap: 6px;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text"
                                           name="name"
                                           value="{{ $group->name }}"
                                           class="form-control form-control-sm"
                                           style="min-width: 190px; height: 30px;"
                                           required>
                                    <button type="submit" class="btn btn-sm btn-primary py-0 px-2" style="height: 30px;" title="Save Group Name">
                                        <i class="fa fa-check"></i> Save
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary py-0 px-2 btn-cancel-group-edit"
                                            data-group-id="{{ $group->id }}"
                                            style="height: 30px;"
                                            title="Cancel">
                                        &times;
                                    </button>
                                </form>
                            </div>

                            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                @if ($serviceGroups->count() > 1)
                                    <form action="{{ route('admin.service-groups.update-order', $group->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary btn-move-group-up" title="Move Up" {{ $loop->first ? 'disabled' : '' }}>
                                            <i class="fa fa-arrow-up"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.service-groups.update-order', $group->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary btn-move-group-down" title="Move Down" {{ $loop->last ? 'disabled' : '' }}>
                                            <i class="fa fa-arrow-down"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.services.create', ['group_id' => $group->id]) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-plus mr-1"></i> Add Service
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-delete-group"
                                        data-toggle="modal"
                                        data-target="#deleteGroupModal"
                                        data-url="{{ route('admin.service-groups.destroy', $group->id) }}"
                                        data-name="{{ $group->name }}"
                                        data-services="{{ $group->services_count }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-muted small">
                    No service groups created yet. Create a group above and assign services to organize them for users.
                </div>
            @endif
        </div>

        <form method="GET" action="{{ route('admin.services.index') }}" class="row align-items-end mb-3">
            <div class="col-md-4 mb-2">
                <label class="form-label text-dark">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by service name or tagline...">
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label text-dark">Group</label>
                <select name="group_id" class="form-control">
                    <option value="">All Groups</option>
                    <option value="ungrouped" @selected((string) ($groupId ?? '') === 'ungrouped')>Ungrouped</option>
                    @foreach ($serviceGroups ?? [] as $group)
                        <option value="{{ $group->id }}" @selected((string) ($groupId ?? '') === (string) $group->id)>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label text-dark">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="disabled" @selected($status === 'disabled')>Disabled</option>
                </select>
            </div>
            <div class="col-md-3 mb-2 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if ($search !== '' || $status || ($groupId ?? '') !== '')
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @if ($services->count() > 1)
            <div class="d-flex flex-wrap justify-content-between align-items-center p-2 px-3 mb-3 rounded light-surface" style="gap: 10px;">
                <small class="text-muted" id="orderStatusText">
                    Drag and drop rows to arrange services, then click <strong>Save Order</strong>.
                </small>
                <form id="saveServicesOrderForm" action="{{ route('admin.services.save-order') }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <div id="orderedIdsInputs"></div>
                    <button type="submit" id="saveServicesOrderBtn" class="btn btn-sm btn-primary" disabled>
                        <i class="fa fa-save mr-1"></i> Save Order
                    </button>
                </form>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-light-custom">
                <thead>
                    <tr>
                        <th style="width: 64px;">Order</th>
                        <th>Service</th>
                        <th>Group</th>
                        <th>Price (TK)</th>
                        <th>Fields</th>
                        <th>Submissions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="servicesTableBody">
                    @forelse ($services as $service)
                        <tr class="service-drag-row" data-service-id="{{ $service->id }}" draggable="true">
                            <td class="text-center">
                                <span class="drag-handle" title="Drag to reorder">
                                    <i class="fas fa-grip-vertical"></i>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center" style="gap: 12px;">
                                    @if ($service->icon_path)
                                        <img src="{{ service_media_url($service->icon_path) }}"
                                             alt="{{ $service->name }}"
                                             class="service-icon-thumb">
                                    @else
                                        <span class="service-icon-placeholder">
                                            <i class="fa fa-layer-group"></i>
                                        </span>
                                    @endif
                                    <div style="min-width: 190px;">
                                        <div class="service-tagline-display d-flex align-items-center" id="taglineDisplay{{ $service->id }}" style="gap: 6px;">
                                            <span class="font-weight-bold {{ $service->tagline ? 'text-dark' : 'text-muted font-italic' }}" style="font-size: 15px;">
                                                {{ $service->tagline ?: 'No short tagline' }}
                                            </span>
                                            <button type="button"
                                                    class="btn btn-xs btn-outline-secondary py-0 px-1 btn-toggle-tagline-edit"
                                                    data-service-id="{{ $service->id }}"
                                                    title="Quick edit short tagline">
                                                <i class="fa fa-pen" style="font-size: 11px;"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.services.update-tagline', $service->id) }}"
                                              method="POST"
                                              class="service-tagline-edit-form align-items-center mt-1"
                                              id="taglineEditForm{{ $service->id }}"
                                              style="display: none; gap: 4px;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text"
                                                   name="tagline"
                                                   value="{{ $service->tagline ?? '' }}"
                                                   placeholder="Short tagline..."
                                                   class="form-control form-control-sm"
                                                   style="min-width: 150px; height: 30px;">
                                            <button type="submit" class="btn btn-sm btn-primary py-0 px-2" style="height: 30px;" title="Save Tagline">
                                                <i class="fa fa-check"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary py-0 px-2 btn-cancel-tagline-edit"
                                                    data-service-id="{{ $service->id }}"
                                                    style="height: 30px;"
                                                    title="Cancel">
                                                &times;
                                            </button>
                                        </form>
                                        <small class="text-muted d-block">{{ $service->name }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.services.update-group', $service->id) }}" method="POST" class="mb-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="service_group_id"
                                            class="form-control form-control-sm"
                                            style="min-width: 150px;"
                                            onchange="this.form.submit()">
                                        <option value="">-- Ungrouped --</option>
                                        @foreach ($serviceGroups ?? [] as $group)
                                            <option value="{{ $group->id }}" @selected((int) $service->service_group_id === (int) $group->id)>
                                                {{ $group->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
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
                                   class="btn btn-sm btn-submissions-dark">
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
                            <td colspan="8" class="text-center text-muted py-5">
                                No dynamic services found. Click <strong>Create New Service</strong> to build your first form!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
            <small class="text-muted">
                Showing {{ $services->count() }} {{ \Illuminate\Support\Str::plural('service', $services->count()) }}
            </small>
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
                <p class="mb-2">Are you sure you want to permanently delete service <strong id="deleteServiceName"></strong>?</p>
                <p class="text-danger small mb-0" id="deleteServiceWarning"></p>
            </div>
            <div class="modal-footer">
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

<!-- Delete Group Confirmation Modal -->
<div class="modal fade" id="deleteGroupModal" tabindex="-1" role="dialog" aria-labelledby="deleteGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="deleteGroupModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Delete Group
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to delete service group <strong id="deleteGroupName"></strong>?</p>
                <p class="text-muted small mb-0" id="deleteGroupWarning"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteGroupForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete Group</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Disable All Confirmation Modal -->
<div class="modal fade" id="toggleAllModal" tabindex="-1" role="dialog" aria-labelledby="toggleAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="toggleAllModalLabel">Disable All Services</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to mark <strong>all services</strong> as disabled? Users will not be able to submit any service until re-enabled.
            </div>
            <div class="modal-footer">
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
            $('#deleteServiceWarning').text('Only the service and its form fields will be deleted. Existing ' + submissions + ' submission(s), notifications, and user balances will remain intact.');
        } else {
            $('#deleteServiceWarning').text('The service and its configured form fields will be deleted.');
        }
    });

    $(document).on('click', '.btn-toggle-tagline-edit', function () {
        const id = $(this).data('service-id');
        $('#taglineDisplay' + id).removeClass('d-flex').hide();
        $('#taglineEditForm' + id).css('display', 'flex');
        $('#taglineEditForm' + id + ' input[name="tagline"]').focus();
    });

    $(document).on('click', '.btn-cancel-tagline-edit', function () {
        const id = $(this).data('service-id');
        $('#taglineEditForm' + id).hide();
        $('#taglineDisplay' + id).addClass('d-flex').show();
    });

    $(document).on('click', '.btn-toggle-group-edit', function () {
        const id = $(this).data('group-id');
        $('#groupDisplay' + id).removeClass('d-flex').hide();
        $('#groupEditForm' + id).css('display', 'flex');
        $('#groupEditForm' + id + ' input[name="name"]').focus().select();
    });

    $(document).on('click', '.btn-cancel-group-edit', function () {
        const id = $(this).data('group-id');
        $('#groupEditForm' + id).hide();
        $('#groupDisplay' + id).addClass('d-flex').show();
    });

    $(document).on('click', '.btn-delete-group', function () {
        const url = $(this).data('url');
        const name = $(this).data('name');
        const servicesCount = parseInt($(this).data('services'), 10) || 0;

        $('#deleteGroupForm').attr('action', url);
        $('#deleteGroupName').text('"' + name + '"');
        if (servicesCount > 0) {
            $('#deleteGroupWarning').text('The ' + servicesCount + ' service(s) inside this group will not be deleted; they will become ungrouped.');
        } else {
            $('#deleteGroupWarning').text('This empty group will be removed.');
        }
    });

    (function () {
        const tbody = document.getElementById('servicesTableBody');
        const saveBtn = document.getElementById('saveServicesOrderBtn');
        const saveForm = document.getElementById('saveServicesOrderForm');
        const inputsWrap = document.getElementById('orderedIdsInputs');
        const statusText = document.getElementById('orderStatusText');

        if (!tbody || !saveBtn || !saveForm || !inputsWrap) {
            return;
        }

        function getRows() {
            return Array.from(tbody.querySelectorAll('tr[data-service-id]'));
        }

        const initialIds = getRows().map(row => row.dataset.serviceId).join(',');

        function syncOrderUi() {
            const rows = getRows();
            const currentIds = rows.map(row => row.dataset.serviceId).join(',');
            const hasChanged = currentIds !== initialIds;
            saveBtn.disabled = !hasChanged;

            if (statusText) {
                if (hasChanged) {
                    statusText.innerHTML = '<span class="text-primary font-weight-bold">Order changed. Click Save Order to apply.</span>';
                } else {
                    statusText.innerHTML = 'Drag and drop rows to arrange services, then click <strong>Save Order</strong>.';
                }
            }
        }

        let draggedRow = null;

        tbody.addEventListener('dragstart', function (e) {
            if (e.target.closest('input, button, a, select, textarea')) {
                e.preventDefault();
                return;
            }
            const row = e.target.closest('tr.service-drag-row');
            if (!row) {
                return;
            }
            draggedRow = row;
            row.classList.add('is-dragging');
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.serviceId || '');
            }
        });

        tbody.addEventListener('dragover', function (e) {
            e.preventDefault();
            if (!draggedRow) {
                return;
            }
            const targetRow = e.target.closest('tr.service-drag-row');
            if (!targetRow || targetRow === draggedRow) {
                return;
            }

            const rect = targetRow.getBoundingClientRect();
            const insertAfter = (e.clientY - rect.top) > (rect.height / 2);
            if (insertAfter) {
                tbody.insertBefore(draggedRow, targetRow.nextElementSibling);
            } else {
                tbody.insertBefore(draggedRow, targetRow);
            }
        });

        tbody.addEventListener('drop', function (e) {
            e.preventDefault();
            if (draggedRow) {
                syncOrderUi();
            }
        });

        tbody.addEventListener('dragend', function () {
            if (draggedRow) {
                draggedRow.classList.remove('is-dragging');
                draggedRow = null;
                syncOrderUi();
            }
        });

        saveForm.addEventListener('submit', function () {
            inputsWrap.innerHTML = '';
            getRows().forEach(row => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ordered_ids[]';
                input.value = row.dataset.serviceId;
                inputsWrap.appendChild(input);
            });
        });

        syncOrderUi();
    })();
</script>
@endsection
