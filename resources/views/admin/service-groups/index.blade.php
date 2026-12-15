@extends('layouts.app')

@section('page-title', 'Manage Groups')

@section('css')
@include('services._light-theme')
<style>
    .group-card-item {
        transition: border-color 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease, background-color 0.15s ease;
    }
    .group-card-item:hover {
        border-color: #4f46e5 !important;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.1);
    }
    .group-card-item.is-dragging {
        opacity: 0.45;
        background-color: #eef2ff !important;
    }
    .group-drag-handle {
        cursor: grab;
        color: #64748b;
        padding: 6px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .group-drag-handle:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }
    .group-drag-handle:active {
        cursor: grabbing;
    }
    .group-title-link {
        color: #0f172a !important;
        text-decoration: none !important;
    }
    .group-title-link:hover {
        color: #4f46e5 !important;
    }
</style>
@endsection

@section('main-content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div>
                <h3 class="mb-1 text-dark">Manage Groups</h3>
                <p class="text-muted mb-0">
                    Click any group to view and manage all services inside it, hide/unhide groups, or drag to reorder.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @if ($totalServices > 0)
                    @if ($activeServices > 0)
                        <button type="button"
                                class="btn btn-outline-warning btn-sm"
                                data-toggle="modal"
                                data-target="#toggleAllModal">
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
                <a href="{{ route('admin.service-groups.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-folder-plus mr-1"></i> Create Group
                </a>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Create Service
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3 mb-2">
                <div class="p-3 rounded" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                    <div class="small text-muted">Total Groups</div>
                    <h4 class="mb-0 text-dark">{{ $totalGroups }}</h4>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="p-3 rounded" style="background: #f8fafc; border: 1px solid #cbd5e1;">
                    <div class="small text-muted">Total Services</div>
                    <h4 class="mb-0 text-dark">{{ $totalServices }}</h4>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="p-3 rounded" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                    <div class="small text-muted">Active Services</div>
                    <h4 class="mb-0 text-success">{{ $activeServices }}</h4>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="p-3 rounded" style="background: #fef2f2; border: 1px solid #fecaca;">
                    <div class="small text-muted">Disabled Services</div>
                    <h4 class="mb-0 text-danger">{{ $totalServices - $activeServices }}</h4>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.service-groups.index') }}" class="row align-items-end mb-3">
            <div class="col-md-8 mb-2">
                <label class="form-label text-dark">Search Groups</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by group name...">
            </div>
            <div class="col-md-4 mb-2 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if ($search !== '')
                    <a href="{{ route('admin.service-groups.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @if ($serviceGroups->count() > 1)
            <div class="d-flex flex-wrap justify-content-between align-items-center p-2 px-3 mb-3 rounded light-surface" style="gap: 10px;">
                <small class="text-muted" id="groupOrderStatusText">
                    Drag and drop groups to arrange their order, then click <strong>Save Order</strong>.
                </small>
                <form id="saveGroupsOrderForm" action="{{ route('admin.service-groups.save-order') }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <div id="orderedGroupIdsInputs"></div>
                    <button type="submit" id="saveGroupsOrderBtn" class="btn btn-sm btn-primary" disabled>
                        <i class="fa fa-save mr-1"></i> Save Order
                    </button>
                </form>
            </div>
        @endif

        <div class="d-flex flex-column" id="groupsListContainer" style="gap: 12px;">
            @forelse ($serviceGroups as $group)
                <div class="p-3 rounded bg-white group-card-item group-drag-row"
                     data-group-id="{{ $group->id }}"
                     draggable="true"
                     style="border: 1px solid #cbd5e1;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
                        <div class="d-flex align-items-center flex-wrap" style="gap: 12px; flex: 1; min-width: 240px;">
                            <span class="group-drag-handle" title="Drag to reorder">
                                <i class="fas fa-grip-vertical"></i>
                            </span>
                            <a href="{{ route('admin.service-groups.show', $group->id) }}"
                               class="d-inline-flex align-items-center justify-content-center rounded text-decoration-none overflow-hidden"
                               style="width: 44px; height: 44px; background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe;">
                                @if ($group->icon_path)
                                    <img src="{{ service_media_url($group->icon_path) }}"
                                         alt="{{ $group->name }}"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="{{ $group->resolvedIconClass() }}" style="font-size: 18px;"></i>
                                @endif
                            </a>
                            <div style="flex: 1; min-width: 180px;">
                                <div class="group-name-display d-flex align-items-center flex-wrap" id="groupDisplay{{ $group->id }}" style="gap: 8px;">
                                    <a href="{{ route('admin.service-groups.show', $group->id) }}"
                                       class="font-weight-bold group-title-link"
                                       style="font-size: 16px;">
                                        {{ $group->name }}
                                    </a>
                                    <span class="badge badge-primary">
                                        {{ $group->services_count }} {{ \Illuminate\Support\Str::plural('service', $group->services_count) }}
                                    </span>
                                    @if ($group->services_count > 0)
                                        <span class="badge badge-success">{{ $group->active_services_count }} Active</span>
                                    @endif
                                    <span class="badge {{ $group->is_active ? 'badge-info' : 'badge-danger' }}">
                                        {{ $group->is_active ? 'Visible' : 'Hidden' }}
                                    </span>
                                    <button type="button"
                                            class="btn btn-xs btn-outline-secondary py-0 px-2 btn-toggle-group-edit"
                                            data-group-id="{{ $group->id }}"
                                            title="Rename group">
                                        <i class="fa fa-pen" style="font-size: 11px;"></i> Rename
                                    </button>
                                    <button type="button"
                                            class="btn btn-xs btn-outline-primary py-0 px-2 btn-toggle-group-icon-edit"
                                            data-group-id="{{ $group->id }}"
                                            title="Change group icon">
                                        <i class="fas fa-shapes" style="font-size: 11px;"></i> Icon
                                    </button>
                                </div>

                                <form action="{{ route('admin.service-groups.update', $group->id) }}"
                                      method="POST"
                                      class="group-name-edit-form align-items-center mt-1"
                                      id="groupEditForm{{ $group->id }}"
                                      style="display: none; gap: 6px;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text"
                                           name="name"
                                           value="{{ $group->name }}"
                                           class="form-control form-control-sm"
                                           style="max-width: 260px; height: 32px;"
                                           required>
                                    <button type="submit" class="btn btn-sm btn-primary py-0 px-2" style="height: 32px;">
                                        <i class="fa fa-check mr-1"></i> Save
                                    </button>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary py-0 px-2 btn-cancel-group-edit"
                                            data-group-id="{{ $group->id }}"
                                            style="height: 32px;">
                                        &times;
                                    </button>
                                </form>

                                <form action="{{ route('admin.service-groups.update', $group->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="group-icon-edit-form mt-2 p-2 rounded border bg-light"
                                      id="groupIconEditForm{{ $group->id }}"
                                      style="display: none; max-width: 520px;">
                                    @csrf
                                    @method('PATCH')
                                    @include('admin.partials._icon-picker-field', [
                                        'pickerId' => 'groupIconPicker' . $group->id,
                                        'iconClass' => $group->resolvedIconClass(),
                                        'defaultIconClass' => \App\Models\ServiceGroup::DEFAULT_ICON_CLASS,
                                        'iconPath' => $group->icon_path,
                                        'compact' => true,
                                        'ignoreOld' => true,
                                    ])
                                    <div class="d-flex justify-content-end mt-2" style="gap: 6px;">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary btn-cancel-group-icon-edit"
                                                data-group-id="{{ $group->id }}">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="fa fa-save mr-1"></i> Save Icon
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                            <a href="{{ route('admin.service-groups.show', $group->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="fa fa-list mr-1"></i> Manage Services
                            </a>
                            <form action="{{ route('admin.service-groups.toggle-status', $group->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="btn btn-sm {{ $group->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                    <i class="fa {{ $group->is_active ? 'fa-eye-slash' : 'fa-eye' }} mr-1"></i>
                                    {{ $group->is_active ? 'Hide' : 'Unhide' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.services.create', ['group_id' => $group->id, 'return_to' => 'group']) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-plus mr-1"></i> Add Service
                            </a>
                            <button type="button"
                                    class="btn btn-sm btn-danger btn-delete-group"
                                    data-toggle="modal"
                                    data-target="#deleteGroupModal"
                                    data-url="{{ route('admin.service-groups.destroy', $group->id) }}"
                                    data-name="{{ $group->name }}"
                                    data-services="{{ $group->services_count }}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-5 rounded text-center text-muted light-surface">
                    No service groups created yet. Click <strong>Create Group</strong> to create your first group!
                </div>
            @endforelse

            @if ($ungroupedServicesCount > 0)
                <div class="p-3 rounded bg-white group-card-item" style="border: 1px dashed #94a3b8;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
                        <div class="d-flex align-items-center" style="gap: 12px;">
                            <a href="{{ route('admin.service-groups.ungrouped') }}"
                               class="d-inline-flex align-items-center justify-content-center rounded text-decoration-none"
                               style="width: 44px; height: 44px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">
                                <i class="fas fa-concierge-bell" style="font-size: 18px;"></i>
                            </a>
                            <div>
                                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                    <a href="{{ route('admin.service-groups.ungrouped') }}"
                                       class="font-weight-bold group-title-link"
                                       style="font-size: 16px;">
                                        Ungrouped Services
                                    </a>
                                    <span class="badge badge-secondary">
                                        {{ $ungroupedServicesCount }} {{ \Illuminate\Support\Str::plural('service', $ungroupedServicesCount) }}
                                    </span>
                                    <span class="badge badge-success">{{ $ungroupedActiveCount }} Active</span>
                                </div>
                                <small class="text-muted">Services not assigned to any group yet.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <a href="{{ route('admin.service-groups.ungrouped') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-list mr-1"></i> Manage Services
                            </a>
                        </div>
                    </div>
                </div>
            @endif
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

@include('admin.partials._icon-picker-modal')
@endsection

@section('javascript')
<script>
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

    $(document).on('click', '.btn-toggle-group-icon-edit', function () {
        const id = $(this).data('group-id');
        $('#groupIconEditForm' + id).toggle();
    });

    $(document).on('click', '.btn-cancel-group-icon-edit', function () {
        const id = $(this).data('group-id');
        $('#groupIconEditForm' + id).hide();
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
        const container = document.getElementById('groupsListContainer');
        const saveBtn = document.getElementById('saveGroupsOrderBtn');
        const saveForm = document.getElementById('saveGroupsOrderForm');
        const inputsWrap = document.getElementById('orderedGroupIdsInputs');
        const statusText = document.getElementById('groupOrderStatusText');

        if (!container || !saveBtn || !saveForm || !inputsWrap) {
            return;
        }

        function getRows() {
            return Array.from(container.querySelectorAll('.group-drag-row[data-group-id]'));
        }

        const initialIds = getRows().map(row => row.dataset.groupId).join(',');

        function syncOrderUi() {
            const rows = getRows();
            const currentIds = rows.map(row => row.dataset.groupId).join(',');
            const hasChanged = currentIds !== initialIds;
            saveBtn.disabled = !hasChanged;

            if (statusText) {
                if (hasChanged) {
                    statusText.innerHTML = '<span class="text-primary font-weight-bold">Order changed. Click Save Order to confirm.</span>';
                } else {
                    statusText.innerHTML = 'Drag and drop groups to arrange their order, then click <strong>Save Order</strong>.';
                }
            }
        }

        let draggedRow = null;

        container.addEventListener('dragstart', function (e) {
            if (e.target.closest('input, button, a, select, textarea, label, .group-icon-edit-form')) {
                e.preventDefault();
                return;
            }
            const row = e.target.closest('.group-drag-row[data-group-id]');
            if (!row) {
                return;
            }
            draggedRow = row;
            row.classList.add('is-dragging');
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.groupId || '');
            }
        });

        container.addEventListener('dragover', function (e) {
            e.preventDefault();
            if (!draggedRow) {
                return;
            }
            const targetRow = e.target.closest('.group-drag-row[data-group-id]');
            if (!targetRow || targetRow === draggedRow) {
                return;
            }

            const rect = targetRow.getBoundingClientRect();
            const insertAfter = (e.clientY - rect.top) > (rect.height / 2);
            if (insertAfter) {
                container.insertBefore(draggedRow, targetRow.nextElementSibling);
            } else {
                container.insertBefore(draggedRow, targetRow);
            }
        });

        container.addEventListener('drop', function (e) {
            e.preventDefault();
            if (draggedRow) {
                syncOrderUi();
            }
        });

        container.addEventListener('dragend', function () {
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
                input.value = row.dataset.groupId;
                inputsWrap.appendChild(input);
            });
        });

        syncOrderUi();
    })();
</script>
@endsection
