@extends('layouts.app')

@section('page-title', 'Dynamic Services')

@section('css')
@include('services._light-theme')
@include('admin.services._services-table-styles')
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
                <a href="{{ route('admin.service-groups.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-folder-open mr-1"></i> Manage Groups
                </a>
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

        @include('admin.services._services-table', [
            'services' => $services,
            'serviceGroups' => $serviceGroups,
            'returnToGroup' => false,
            'emptyMessage' => 'No dynamic services created yet. Click Create New Service to build your first form!',
        ])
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
@include('admin.services._services-table-scripts')
@endsection
