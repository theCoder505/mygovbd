@php
    $dashboard = true;
@endphp
@extends('layouts.app')
@section('css')
    <style>
        label span {
            margin-left: 5px
        }
    </style>
@endsection
@section('main-content')
    <div class="ecommerce-widget">
        <div class="row">
            @php
                $role = auth()->user()->role;
            @endphp
            @if ($role == 1)
                <div class="col-lg-4 mb-4">
                    <div class="card text-white h-100" >
                        <div class="card-body" style="background: #5969ff;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                    <div>
                                        <h3 class="text-white text-capitalize">Total User </h3>
                                    </div>
                                    <div class="text-lg fw-bold">{{ DB::table('users')->where('role', '!=', 1)->count() }}
                                    </div>
                                </div>

                                <i class="fa fa-users" style="font-size: 40px"></i>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between small" style="background: #5969ff;">
                            <a class="text-white stretched-link" href="{{ route('all-users') }}">View All</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card  text-white h-100" style="background: #ef172c;">
                        <div class="card-body" style="background: #ef172c;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                    <div>
                                        <h3 class="text-white text-capitalize">Total Information </h3>
                                    </div>
                                    <div class="text-lg fw-bold">{{ DB::table('information')->count() }} </div>
                                </div>
                                <i class="fa fa-info" style="font-size: 40px"></i>
                                    <a class="text-white stretched-link" href="{{ route('all_information') }}">View All</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if ($role != 1)
                <div class="col-lg-6 mb-4">
                    <div class="card text-white h-100" style="background: #5969ff;">
                        <div class="card-body" style="background: #5969ff;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="me-3">
                                    <div>
                                        <h3 class="text-white text-capitalize">Wallet Balance</h3>
                                    </div>
                                    <div class="text-lg fw-bold" style="font-size: 24px;">
                                        {{ number_format(total_amount(), 2) }} TK
                                    </div>
                                </div>
                                <i class="fas fa-wallet" style="font-size: 40px"></i>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-between small" style="background: #4756e6;">
                            <a class="text-white stretched-link" href="{{ route('recharge') }}">Recharge Account</a>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-lg-{{$role==1?4:6}}  mb-4">
                <div class="card   text-white h-100"  style="background: #2ec551 ;">
                    <div class="card-body" style="background: #2ec551 ;">
                        <div class="d-flex justify-content-between align-items-center"  >
                            <div class="me-3">
                                <div>
                                    <h3 class="text-white text-capitalize">Your added Information </h3>
                                </div>
                                <div class="text-lg fw-bold">
                                    {{ DB::table('information')->where('created_by', auth()->id())->count() }} </div>
                            </div>
                            <i class="fa fa-info" style="font-size: 40px"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="{{ route('information.index') }}">View List</a>
                    </div>
                </div>
            </div>
        </div>
        @php
            $allDashboardServices = \App\Models\Service::ordered()->get();
            $activeDashboardServicesCount = $allDashboardServices->where('is_active', true)->count();
            $dashboardNotifications = collect();
            $dashboardUnreadNotificationsCount = 0;
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                $dashboardUnreadNotificationsCount = auth()->user()->unreadNotifications()->count();
                $dashboardNotifications = auth()->user()->notifications()->latest()->limit(6)->get();
            }
        @endphp
        @if ($role == 1)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <h3 class="mb-0 text-white"><i class="fas fa-bell mr-2"></i>Recent Service Notifications</h3>
                                @if ($dashboardUnreadNotificationsCount > 0)
                                    <span class="badge badge-danger">{{ $dashboardUnreadNotificationsCount }} Unread</span>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap" style="gap: 8px;">
                                @if ($dashboardUnreadNotificationsCount > 0)
                                    <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm">
                                            <i class="fa fa-check-double mr-1"></i> Mark All Read
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.notifications.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-bell mr-1"></i> View All Notifications
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @forelse ($dashboardNotifications as $notification)
                                @php
                                    $nData = $notification->data ?? [];
                                    $isUnread = is_null($notification->read_at);
                                    $nServiceName = $nData['service_name'] ?? 'Service';
                                    $nMessage = $nData['message'] ?? (($nData['applicant_name'] ?? 'User') . ' submitted ' . $nServiceName);
                                @endphp
                                <a href="{{ route('admin.notifications.visit', $notification->id) }}"
                                    class="d-flex justify-content-between align-items-center py-2 px-3 rounded mb-1 text-decoration-none"
                                    style="gap: 10px; background: {{ $isUnread ? 'rgba(89, 105, 255, 0.16)' : 'rgba(255, 255, 255, 0.04)' }}; border: 1px solid {{ $isUnread ? 'rgba(89, 105, 255, 0.45)' : 'rgba(255, 255, 255, 0.12)' }};">
                                    <span class="small text-truncate {{ $isUnread ? 'font-weight-bold text-white' : 'font-weight-normal text-light' }}">
                                        {{ $nMessage }}
                                    </span>
                                    <small class="text-muted flex-shrink-0" style="font-size: 11px;">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </a>
                            @empty
                                <div class="text-center text-muted py-3">
                                    No service submission notifications yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                            <h3 class="mb-0 text-white"><i class="fas fa-list-alt mr-2"></i>Dynamic Services System</h3>
                            <div class="d-flex flex-wrap" style="gap: 8px;">
                                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-light btn-sm">
                                    <i class="fa fa-list mr-1"></i> Manage Services
                                </a>
                                <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus mr-1"></i> Create New Service
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="p-3 rounded" style="background: rgba(89, 105, 255, 0.15); border: 1px solid rgba(89, 105, 255, 0.3);">
                                        <div class="small text-muted">Total Services</div>
                                        <h4 class="mb-0 text-white">{{ $allDashboardServices->count() }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="p-3 rounded" style="background: rgba(46, 197, 81, 0.15); border: 1px solid rgba(46, 197, 81, 0.3);">
                                        <div class="small text-muted">Active Services</div>
                                        <h4 class="mb-0 text-success">{{ $activeDashboardServicesCount }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="p-3 rounded" style="background: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.3);">
                                        <div class="small text-muted">Pending Submissions</div>
                                        <h4 class="mb-0 text-warning">{{ \App\Models\ServiceSubmission::where('status', 'Pending')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <h4 class="mb-0 text-white"><i class="fas fa-bell mr-2"></i>My Notifications</h4>
                                @if ($dashboardUnreadNotificationsCount > 0)
                                    <span class="badge badge-danger">{{ $dashboardUnreadNotificationsCount }} Unread</span>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap" style="gap: 8px;">
                                @if ($dashboardUnreadNotificationsCount > 0)
                                    <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm">
                                            <i class="fa fa-check-double mr-1"></i> Mark All Read
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('notifications.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-bell mr-1"></i> View All Notifications
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @forelse ($dashboardNotifications as $notification)
                                @php
                                    $nData = $notification->data ?? [];
                                    $isUnread = is_null($notification->read_at);
                                    $nServiceName = $nData['service_name'] ?? 'Service';
                                    $nMessage = $nData['message'] ?? "Your application for {$nServiceName} has been accepted.";
                                @endphp
                                <a href="{{ route('notifications.visit', $notification->id) }}"
                                    class="d-flex justify-content-between align-items-center py-2 px-3 rounded mb-1 text-decoration-none"
                                    style="gap: 10px; background: {{ $isUnread ? 'rgba(46, 197, 81, 0.14)' : 'rgba(255, 255, 255, 0.04)' }}; border: 1px solid {{ $isUnread ? 'rgba(46, 197, 81, 0.45)' : 'rgba(255, 255, 255, 0.12)' }};">
                                    <span class="small text-truncate {{ $isUnread ? 'font-weight-bold text-white' : 'font-weight-normal text-light' }}">
                                        {{ $nMessage }}
                                    </span>
                                    <small class="text-muted flex-shrink-0" style="font-size: 11px;">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </a>
                            @empty
                                <div class="text-center text-muted py-3">
                                    No notifications yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            @if ($allDashboardServices->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark text-white">
                            <h4 class="mb-0 text-white"><i class="fas fa-concierge-bell mr-2"></i>Available Services</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($allDashboardServices as $svc)
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 rounded h-100 d-flex flex-column justify-content-between" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12);">
                                            <div class="d-flex align-items-center mb-2" style="gap: 12px;">
                                                @if ($svc->icon_path)
                                                    <img src="{{ service_media_url($svc->icon_path) }}" alt="{{ $svc->name }}" style="width: 42px; height: 42px; object-fit: cover; border-radius: 8px;">
                                                @else
                                                    <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 42px; height: 42px; background: rgba(89,105,255,0.2); color: #8ea0ff; border: 1px solid rgba(89,105,255,0.35);">
                                                        <i class="fa fa-layer-group"></i>
                                                    </span>
                                                @endif
                                                <div style="flex: 1; min-width: 0;">
                                                    <div class="font-weight-bold text-white d-flex align-items-center" style="gap: 6px;">
                                                        <span class="text-truncate">{{ $svc->name }}</span>
                                                        @if (!$svc->is_active)
                                                            <span class="badge badge-danger">Disabled</span>
                                                        @endif
                                                    </div>
                                                    @if ($svc->tagline)
                                                        <small class="text-muted d-block text-truncate">{{ $svc->tagline }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-2">
                                                <span class="badge badge-info">{{ number_format($svc->price, 2) }} TK</span>
                                                <a href="{{ route('services.show', $svc->slug) }}" class="btn btn-sm {{ $svc->is_active ? 'btn-primary' : 'btn-outline-secondary' }}">
                                                    {{ $svc->is_active ? 'Apply / View Results' : 'View Notice / Results' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        @endif
        @if ($role == 1)
            <div class="row">
                <div class=" col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark  text-center">
                            <h2 class="mb-0 text-white"> Add User</h2>
                        </div>
                        <div class="card-body mt-5">

                            <form action="{{ route('user.store') }}" method='post'>
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 mb-3">
                                        <label for="name" class="text-capitalize"> Name <span
                                                class="text-danger">*</span></label>
                                        <input required type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror "
                                            value="{{ old('name') }}" id="name">
                                        @error('name')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6 col-sm-12 mb-3">
                                        <label for="email " class="text-capitalize"> email <span
                                                class="text-danger">*</span></label>
                                        <input required type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror "
                                            value="{{ old('email') }}" id="email ">
                                        @error('email')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6 col-sm-12 mb-3">
                                        <label for="mobile" class="text-capitalize">mobile </label>
                                        <input required type="text" name="mobile"
                                            class="form-control @error('mobile') is-invalid @enderror "
                                            value="{{ old('mobile') }}" id="mobile">
                                        @error('mobile')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6 col-sm-12 mb-3">
                                        <label for="password" class="text-capitalize">password<span
                                                class="text-danger">*</span></label>
                                        <input required type="text" name="password"
                                            class="form-control @error('password') is-invalid @enderror "
                                            value="{{ old('password') }}" id="password">
                                        @error('password')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex  my-3">
                                    <button type="submit" class="btn   btn-primary"> Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class=" col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark  text-center">
                            <h2 class="mb-0 text-white"> Add Hospital</h2>
                        </div>
                        <div class="card-body mt-5">

                            <form action="{{ route('hospital.store') }}" method='post'>
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 mb-3">
                                        <label for="hospital_name" class="text-capitalize">Hospital Name <span
                                                class="text-danger">*</span></label>
                                        <input required type="text" name="hospital_name"
                                            class="form-control @error('hospital_name') is-invalid @enderror "
                                            value="{{ old('hospital_name') }}" id="hospital_name">
                                        @error('hospital_name')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex  my-3">
                                    <button type="submit" class="btn   btn-primary"> Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
               <div class="row">
                <div class=" col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark  text-center">
                            <h2 class="mb-0 text-white"> Add Vaccine Name</h2>
                        </div>
                        <div class="card-body mt-5">

                            <form action="{{ route('vaccine.store') }}" method='post'>
                                @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-sm-12 mb-3">
                                        <label for="vaccine_name" class="text-capitalize">Vaccine Name <span
                                                class="text-danger">*</span></label>
                                        <input required type="text" name="vaccine_name"
                                            class="form-control @error('vaccine_name') is-invalid @enderror "
                                            value="{{ old('vaccine_name') }}" id="hospital_name">
                                        @error('vaccine_name')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="d-flex  my-3">
                                    <button type="submit" class="btn   btn-primary"> Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
