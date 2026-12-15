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
                            <a href="{{ route('admin.services.edit', !empty($returnToGroup) ? [$service->id, 'return_to' => 'group'] : $service->id) }}"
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
                                    data-submissions="{{ $service->submissions_count }}"
                                    data-return-to="{{ !empty($returnToGroup) ? 'group' : '' }}">
                                <i class="fa fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        {{ $emptyMessage ?? 'No dynamic services found.' }}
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
                    <input type="hidden" name="return_to" id="deleteServiceReturnTo" value="">
                    <button type="submit" class="btn btn-danger">Yes, Delete Service</button>
                </form>
            </div>
        </div>
    </div>
</div>
