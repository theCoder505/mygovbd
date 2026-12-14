<li class="nav-item ">
    <a class="nav-link {{ request()->route()->getName() == '' ? 'active' : '' }} " href="/"><i
            class="fa fa-fw fa-user-circle"></i>Dashboard</a>
</li>

@if (auth()->user()->role == 1)
    <a class="nav-link {{ str_starts_with(request()->route()->getName() ?? '', 'admin.services.') ? 'active' : '' }}"
        href="#" data-toggle="collapse"
        aria-expanded="{{ str_starts_with(request()->route()->getName() ?? '', 'admin.services.') ? 'true' : 'false' }}"
        data-target="#submenu-services" aria-controls="submenu-services">
        <i class="fas fa-fw fa-list-alt"></i>Dynamic Services
    </a>
    <div id="submenu-services"
        class="collapse submenu {{ str_starts_with(request()->route()->getName() ?? '', 'admin.services.') ? 'show' : '' }}">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->route()->getName() == 'admin.services.index' ? 'active' : '' }}"
                    href="{{ route('admin.services.index') }}">Manage Services</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->route()->getName() == 'admin.services.create' ? 'active' : '' }}"
                    href="{{ route('admin.services.create') }}">Create Service</a>
            </li>
        </ul>
    </div>
@endif




@if (auth()->check() && isset($sidebarServices) && $sidebarServices->count() > 0)
    @php
        $isAdminSidebar = (int) auth()->user()->role === 1;
        $isSidebarServicesOpen = request()->routeIs('services.show') || request()->routeIs('admin.services.submissions*');
        $currentRouteService = request()->route('service');
        $currentRouteServiceId = is_object($currentRouteService) ? $currentRouteService->id : $currentRouteService;
    @endphp
    <li class="nav-item">
        <a class="nav-link {{ $isSidebarServicesOpen ? 'active' : '' }}" href="#"
            data-toggle="collapse" aria-expanded="{{ $isSidebarServicesOpen ? 'true' : 'false' }}"
            data-target="#submenu-sidebar-services" aria-controls="submenu-sidebar-services">
            <i class="fas fa-fw fa-concierge-bell"></i> Services
        </a>
        <div id="submenu-sidebar-services"
            class="collapse submenu {{ $isSidebarServicesOpen ? 'show' : '' }}">
            <ul class="nav flex-column">
                @foreach ($sidebarServices as $sidebarService)
                    @php
                        $sidebarServiceUrl = $isAdminSidebar
                            ? route('admin.services.submissions', $sidebarService->id)
                            : route('services.show', $sidebarService->slug);
                        $isSidebarItemActive = $isSidebarServicesOpen && (int) $currentRouteServiceId === (int) $sidebarService->id;
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center {{ $isSidebarItemActive ? 'active' : '' }}"
                            href="{{ $sidebarServiceUrl }}"
                            style="gap: 10px; padding-top: 9px; padding-bottom: 9px;">
                            @if ($sidebarService->icon_path)
                                <img src="{{ service_media_url($sidebarService->icon_path) }}"
                                    alt="{{ $sidebarService->name }}"
                                    style="width: 28px; height: 28px; min-width: 28px; flex-shrink: 0; object-fit: cover; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2);">
                            @else
                                <span class="d-inline-flex align-items-center justify-content-center"
                                    style="width: 28px; height: 28px; min-width: 28px; flex-shrink: 0; border-radius: 6px; background: rgba(89, 105, 255, 0.2); color: #8ea0ff; border: 1px solid rgba(89, 105, 255, 0.35);">
                                    <i class="fa fa-layer-group" style="font-size: 13px; margin: 0;"></i>
                                </span>
                            @endif
                            <div style="line-height: 1.25; overflow: hidden; flex: 1;">
                                <div class="d-flex align-items-center justify-content-between" style="gap: 6px;">
                                    <span class="text-truncate"
                                        style="font-weight: 600;">{{ $sidebarService->tagline ?: $sidebarService->name }}</span>
                                    @if (!$sidebarService->is_active)
                                        <span class="badge badge-danger"
                                            style="position: static; right: auto; font-size: 10px; padding: 2px 5px;">Disabled</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </li>
@endif


<li class="nav-item ">
    <a class="nav-link {{ request()->route()->getName() == 'information.create' || request()->route()->getName() == 'information.index' ? 'active' : '' }} "
        href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1"
        aria-controls="submenu-1"><i class="fa fa-fw fa-user-circle"></i>Information</a>
    <div id="submenu-1" class="collapse submenu">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('information.create') }}">Create </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('information.index') }}">List </a>
            </li>
        </ul>
    </div>

    @if (auth()->user()->role == 1)
        <a class="nav-link {{ request()->route()->getName() == 'apostille.index' || request()->route()->getName() == 'apostille.create' || request()->route()->getName() == 'apostille.show' || request()->route()->getName() == 'apostille.edit' ? 'active' : '' }} "
            href="{{ route('apostille.index') }}"><i class="fa fa-fw fa-bars"></i>Apostille</a>

        <a class="nav-link {{ str_starts_with(request()->route()->getName() ?? '', 'police-clearance.') ? 'active' : '' }} "
            href="{{ route('police-clearance.index') }}"><i class="fa fa-fw fa-bars"></i>Police Clearance</a>
    @endif

    @if (auth()->user()->role == 1)
        <a class="nav-link {{ request()->route()->getName() == 'all-users' ? 'active' : '' }}"
            href="{{ route('all-users') }}">
            <i class="fa fa-fw fa-user-circle"></i>Users
        </a>
    @endif
    <a style="position: relative"
        class="nav-link {{ request()->route()->getName() == 'conversation.admin.index' ? 'active' : '' }} "
        href="{{ route('conversation.admin.index') }}"><i class="fa fa-fw fa-user-circle"></i>Conversations
        @php
            $conversations = \App\Models\Conversation::whereNotNull('sender_id')
                ->where('read_status', null)
                ->get()
                ->count();
        @endphp
        @if ($conversations > 0)
            <div style="color:rgb(216, 241, 6);position: absolute; top:0;right:20%;font-weight:bold">
                New {{ $conversations }}
            </div>
        @endif
    </a>

    <a class="nav-link {{ request()->route()->getName() == 'recharge' ? 'active' : '' }}"
        href="{{ route('recharge') }}">
        <img style="width: 50px" src="{{ asset('logo/bkash.png') }}" alt="">
        Recharge Account
    </a>
    @if (auth()->user()->role == 1)
        <a class="nav-link {{ request()->route()->getName() == 'setting' ? 'active' : '' }}"
            href="{{ route('setting') }}">
            <i class="fa fa-fw fa-cog"></i> Settings
        </a>
    @endif
</li>
