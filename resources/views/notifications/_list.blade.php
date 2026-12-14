@php
    $isAdminView = ($routePrefix ?? 'notifications') === 'admin.notifications';
@endphp

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div>
                <h3 class="mb-1 text-dark">
                    <i class="fas fa-bell text-primary mr-2"></i>{{ $pageHeading }}
                </h3>
                <p class="text-muted mb-0">
                    {{ $pageSubheading }}
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @if ($unreadCount > 0)
                    <form action="{{ route($routePrefix . '.mark-all-read') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="fa fa-check-double mr-1"></i> Mark All as Read
                        </button>
                    </form>
                @endif
                @if ($isAdminView)
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-list mr-1"></i> Manage Services
                    </a>
                @else
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-home mr-1"></i> Dashboard
                    </a>
                @endif
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                    <div class="small text-muted">Total Notifications</div>
                    <h4 class="mb-0 text-dark">{{ $totalCount }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #fffbeb; border: 1px solid #fde68a;">
                    <div class="small text-muted">Unread</div>
                    <h4 class="mb-0 text-warning">{{ $unreadCount }}</h4>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="p-3 rounded" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                    <div class="small text-muted">Read</div>
                    <h4 class="mb-0 text-success">{{ $readCount }}</h4>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 12px;">
            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route($routePrefix . '.index', array_filter(['filter' => 'all', 'search' => $search])) }}"
                    class="btn {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All ({{ $totalCount }})
                </a>
                <a href="{{ route($routePrefix . '.index', array_filter(['filter' => 'unread', 'search' => $search])) }}"
                    class="btn {{ $filter === 'unread' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Unread ({{ $unreadCount }})
                </a>
                <a href="{{ route($routePrefix . '.index', array_filter(['filter' => 'read', 'search' => $search])) }}"
                    class="btn {{ $filter === 'read' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Read ({{ $readCount }})
                </a>
            </div>

            <form method="GET" action="{{ route($routePrefix . '.index') }}" class="d-flex align-items-center" style="gap: 8px; min-width: 280px;">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                    placeholder="{{ $searchPlaceholder }}">
                <button type="submit" class="btn btn-sm btn-primary">Search</button>
                @if ($search !== '')
                    <a href="{{ route($routePrefix . '.index', ['filter' => $filter]) }}"
                        class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>

        @if ($totalCount > 0)
            <form id="bulkDeleteForm" action="{{ route($routePrefix . '.bulk-destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="delete_scope" id="bulkDeleteScope" value="selected">
            </form>

            <div class="d-flex flex-wrap justify-content-between align-items-center p-2 px-3 mb-3 rounded"
                style="background: #ffffff; border: 1px solid #e2e8f0; gap: 10px;">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="selectAllNotifications">
                    <label class="form-check-label text-dark font-weight-bold small" for="selectAllNotifications">
                        Select All on Page
                    </label>
                    <span class="small text-muted ml-2" id="selectedNotificationsCount">0 selected</span>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <button type="button"
                            id="deleteSelectedBtn"
                            class="btn btn-sm btn-outline-danger btn-open-delete-notif-modal"
                            data-toggle="modal"
                            data-target="#deleteNotificationModal"
                            data-mode="selected"
                            disabled>
                        <i class="fa fa-trash mr-1"></i> Delete Selected
                    </button>
                    <button type="button"
                            id="deleteAllBtn"
                            class="btn btn-sm btn-danger btn-open-delete-notif-modal"
                            data-toggle="modal"
                            data-target="#deleteNotificationModal"
                            data-mode="all">
                        <i class="fa fa-trash-alt mr-1"></i> Delete All
                    </button>
                </div>
            </div>
        @endif

        <div class="d-flex flex-column" style="gap: 6px;">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = is_null($notification->read_at);
                    $serviceName = $data['service_name'] ?? 'Service';
                    $message = $data['message'] ?? "Update on {$serviceName}.";
                    $iconPath = $data['service_icon_path'] ?? null;
                @endphp
                <div class="notification-row {{ $isUnread ? 'is-unread' : '' }}">
                    <div class="flex-shrink-0 d-flex align-items-center">
                        <input type="checkbox"
                               name="ids[]"
                               value="{{ $notification->id }}"
                               form="bulkDeleteForm"
                               class="notification-select-checkbox"
                               aria-label="Select notification"
                               style="width: 15px; height: 15px; cursor: pointer;">
                    </div>

                    <a href="{{ route($routePrefix . '.visit', $notification->id) }}"
                       class="notification-link-area d-flex align-items-center justify-content-between"
                       style="gap: 10px;">
                        <div class="d-flex align-items-center" style="gap: 10px; min-width: 0; flex: 1;">
                            <div class="notification-icon-box">
                                @if ($iconPath)
                                    <img src="{{ service_media_url($iconPath) }}" alt="{{ $serviceName }}">
                                @else
                                    <i class="fas fa-bell"></i>
                                @endif
                            </div>
                            <div class="text-truncate small {{ $isUnread ? 'font-weight-bold text-dark' : 'font-weight-normal text-dark' }}">
                                @if ($isUnread)
                                    <span class="unread-dot" title="Unread"></span>
                                @endif
                                {{ $message }}
                            </div>
                        </div>
                        <small class="text-muted flex-shrink-0" style="font-size: 11px;">
                            {{ $notification->created_at->diffForHumans() }}
                        </small>
                    </a>

                    <div class="d-flex align-items-center flex-shrink-0" style="gap: 4px;">
                        @if ($isUnread)
                            <form action="{{ route($routePrefix . '.mark-read', $notification->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Mark as read">
                                    <i class="fa fa-check" style="font-size: 11px;"></i>
                                </button>
                            </form>
                        @endif
                        <button type="button"
                                class="btn btn-sm btn-outline-danger py-0 px-2 btn-open-delete-notif-modal"
                                data-toggle="modal"
                                data-target="#deleteNotificationModal"
                                data-mode="single"
                                data-url="{{ route($routePrefix . '.destroy', $notification->id) }}"
                                data-message="{{ $message }}"
                                title="Delete notification">
                            <i class="fa fa-trash" style="font-size: 11px;"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5 border rounded bg-white">
                    <i class="far fa-bell-slash fa-2x mb-2 d-block"></i>
                    No notifications found.
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">
            <small class="text-muted">
                Showing {{ $notifications->firstItem() ?? 0 }} to {{ $notifications->lastItem() ?? 0 }} of
                {{ $notifications->total() }} notifications
            </small>
            {{ $notifications->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Delete Notification Confirmation Modal -->
<div class="modal fade" id="deleteNotificationModal" tabindex="-1" role="dialog" aria-labelledby="deleteNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content text-dark">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="deleteNotificationModalLabel">
                    <i class="fa fa-exclamation-triangle text-danger mr-2"></i>Confirm Delete Notification
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-1" id="deleteNotificationModalMessage">Are you sure you want to delete this notification?</p>
                <p class="text-muted small mb-0" id="deleteNotificationModalSubtext"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="singleDeleteNotificationForm" method="POST" action="" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
                <button type="button" id="confirmDeleteNotificationBtn" class="btn btn-danger">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>
</div>
