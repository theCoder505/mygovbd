@extends('layouts.app')

@section('page-title', $serviceGroup ? $serviceGroup->name . ' - Services' : 'Ungrouped Services')

@section('css')
@include('services._light-theme')
@include('admin.services._services-table-styles')
@endsection

@section('main-content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div>
                <div class="mb-1">
                    <a href="{{ route('admin.service-groups.index') }}" class="small text-primary font-weight-bold text-decoration-none">
                        <i class="fa fa-arrow-left mr-1"></i> Back to Manage Groups
                    </a>
                </div>
                @if ($serviceGroup)
                    <div class="group-name-display d-flex align-items-center flex-wrap" id="groupShowDisplay" style="gap: 10px;">
                        <h3 class="mb-0 text-dark d-flex align-items-center" style="gap: 10px;">
                            @if ($serviceGroup->icon_path)
                                <img src="{{ service_media_url($serviceGroup->icon_path) }}"
                                     alt="{{ $serviceGroup->name }}"
                                     style="width: 36px; height: 36px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
                            @else
                                <i class="{{ $serviceGroup->resolvedIconClass() }} text-primary"></i>
                            @endif
                            <span>{{ $serviceGroup->name }}</span>
                        </h3>
                        <span class="badge {{ $serviceGroup->is_active ? 'badge-info' : 'badge-danger' }}">
                            {{ $serviceGroup->is_active ? 'Visible' : 'Hidden' }}
                        </span>
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                id="btnToggleGroupShowEdit"
                                title="Edit group name or icon">
                            <i class="fa fa-pen mr-1"></i> Edit Group / Icon
                        </button>
                    </div>
                    <form action="{{ route('admin.service-groups.update', $serviceGroup->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="mt-2 p-3 rounded border bg-light"
                          id="groupShowEditForm"
                          style="display: none; max-width: 560px;">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label text-dark small font-weight-bold">Group Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $serviceGroup->name) }}"
                                   class="form-control form-control-sm"
                                   required>
                        </div>
                        <div class="mb-3">
                            @include('admin.partials._icon-picker-field', [
                                'pickerId' => 'groupShowIconPicker',
                                'label' => 'Group Icon (Font Awesome or Image, max 5MB)',
                                'iconClass' => $serviceGroup->resolvedIconClass(),
                                'defaultIconClass' => \App\Models\ServiceGroup::DEFAULT_ICON_CLASS,
                                'iconPath' => $serviceGroup->icon_path,
                                'compact' => true,
                            ])
                        </div>
                        <div class="d-flex justify-content-end" style="gap: 8px;">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnCancelGroupShowEdit">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fa fa-save mr-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                @else
                    <h3 class="mb-0 text-dark">
                        <i class="fas fa-concierge-bell text-secondary mr-2"></i>Ungrouped Services
                    </h3>
                @endif
                <p class="text-muted mb-0 mt-1">
                    Manage services, pricing, ordering, fields, and submissions {{ $serviceGroup ? 'in this group' : 'that are not assigned to a group' }}.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @if ($serviceGroup)
                    <form action="{{ route('admin.service-groups.toggle-status', $serviceGroup->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="btn btn-sm {{ $serviceGroup->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                            <i class="fa {{ $serviceGroup->is_active ? 'fa-eye-slash' : 'fa-eye' }} mr-1"></i>
                            {{ $serviceGroup->is_active ? 'Hide Group' : 'Unhide Group' }}
                        </button>
                    </form>
                    <button type="button"
                            class="btn btn-danger btn-sm"
                            data-toggle="modal"
                            data-target="#deleteGroupModal">
                        <i class="fa fa-trash mr-1"></i> Delete Group
                    </button>
                @endif
                <a href="{{ route('admin.service-groups.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-folder-open mr-1"></i> All Groups
                </a>
                <a href="{{ route('admin.services.create', $serviceGroup ? ['group_id' => $serviceGroup->id, 'return_to' => 'group'] : ['return_to' => 'group']) }}"
                   class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Create Service
                </a>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                    <div class="small text-muted">Services in {{ $serviceGroup ? 'Group' : 'Ungrouped' }}</div>
                    <h4 class="mb-0 text-dark">{{ $totalInGroup }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                    <div class="small text-muted">Active Services</div>
                    <h4 class="mb-0 text-success">{{ $activeInGroup }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #fef2f2; border: 1px solid #fecaca;">
                    <div class="small text-muted">Disabled Services</div>
                    <h4 class="mb-0 text-danger">{{ $totalInGroup - $activeInGroup }}</h4>
                </div>
            </div>
        </div>

        <form method="GET"
              action="{{ $serviceGroup ? route('admin.service-groups.show', $serviceGroup->id) : route('admin.service-groups.ungrouped') }}"
              class="row align-items-end mb-3">
            <div class="col-md-6 mb-2">
                <label class="form-label text-dark">Search</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by service name or tagline...">
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label text-dark">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="disabled" @selected($status === 'disabled')>Disabled</option>
                </select>
            </div>
            <div class="col-md-3 mb-2 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                @if ($search !== '' || $status)
                    <a href="{{ $serviceGroup ? route('admin.service-groups.show', $serviceGroup->id) : route('admin.service-groups.ungrouped') }}"
                       class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        @include('admin.services._services-table', [
            'services' => $services,
            'serviceGroups' => $serviceGroups,
            'returnToGroup' => true,
            'emptyMessage' => $serviceGroup
                ? 'No services in this group yet. Click Create Service to add one.'
                : 'No ungrouped services found.',
        ])
    </div>
</div>

@if ($serviceGroup)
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
                    <p class="mb-2">Are you sure you want to delete service group <strong>"{{ $serviceGroup->name }}"</strong>?</p>
                    <p class="text-muted small mb-0">
                        @if ($totalInGroup > 0)
                            The {{ $totalInGroup }} {{ \Illuminate\Support\Str::plural('service', $totalInGroup) }} inside this group will not be deleted; they will become ungrouped.
                        @else
                            This empty group will be removed.
                        @endif
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('admin.service-groups.destroy', $serviceGroup->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Yes, Delete Group</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('admin.partials._icon-picker-modal')
@endif
@endsection

@section('javascript')
@include('admin.services._services-table-scripts')
<script>
    $('#btnToggleGroupShowEdit').on('click', function () {
        $('#groupShowDisplay').removeClass('d-flex').hide();
        $('#groupShowEditForm').show();
        $('#groupShowEditForm input[name="name"]').focus().select();
    });

    $('#btnCancelGroupShowEdit').on('click', function () {
        $('#groupShowEditForm').hide();
        $('#groupShowDisplay').addClass('d-flex').show();
    });
</script>
@endsection
