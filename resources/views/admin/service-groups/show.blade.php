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
                        <h3 class="mb-0 text-dark">
                            <i class="fas fa-folder-open text-primary mr-2"></i>{{ $serviceGroup->name }}
                        </h3>
                        <span class="badge {{ $serviceGroup->is_active ? 'badge-info' : 'badge-danger' }}">
                            {{ $serviceGroup->is_active ? 'Visible' : 'Hidden' }}
                        </span>
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                id="btnToggleGroupShowEdit"
                                title="Rename group">
                            <i class="fa fa-pen mr-1"></i> Rename Group
                        </button>
                    </div>
                    <form action="{{ route('admin.service-groups.update', $serviceGroup->id) }}"
                          method="POST"
                          class="align-items-center mt-1"
                          id="groupShowEditForm"
                          style="display: none; gap: 8px;">
                        @csrf
                        @method('PATCH')
                        <input type="text"
                               name="name"
                               value="{{ $serviceGroup->name }}"
                               class="form-control form-control-sm"
                               style="max-width: 280px;"
                               required>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fa fa-check mr-1"></i> Save Name
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnCancelGroupShowEdit">
                            Cancel
                        </button>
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
@endsection

@section('javascript')
@include('admin.services._services-table-scripts')
<script>
    $('#btnToggleGroupShowEdit').on('click', function () {
        $('#groupShowDisplay').removeClass('d-flex').hide();
        $('#groupShowEditForm').css('display', 'flex');
        $('#groupShowEditForm input[name="name"]').focus().select();
    });

    $('#btnCancelGroupShowEdit').on('click', function () {
        $('#groupShowEditForm').hide();
        $('#groupShowDisplay').addClass('d-flex').show();
    });
</script>
@endsection
