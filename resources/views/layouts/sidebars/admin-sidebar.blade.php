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




@if (auth()->check() && ((isset($sidebarServiceGroups) && $sidebarServiceGroups->count() > 0) || (isset($sidebarUngroupedServices) && $sidebarUngroupedServices->count() > 0)))
    @php
        $isAdminSidebar = (int) auth()->user()->role === 1;
        $isSidebarServicesOpen = request()->routeIs('services.show') || request()->routeIs('admin.services.submissions*');
        $currentRouteService = request()->route('service');
        $currentRouteServiceId = is_object($currentRouteService) ? $currentRouteService->id : $currentRouteService;
        $hasNonEmptyGroups = isset($sidebarServiceGroups) && $sidebarServiceGroups->contains(fn ($g) => $g->services->isNotEmpty());
    @endphp

    @if (isset($sidebarServiceGroups))
        @foreach ($sidebarServiceGroups as $sidebarGroup)
            @if ($sidebarGroup->services->isNotEmpty() || $isAdminSidebar)
                @php
                    $groupCollapseId = 'submenu-service-group-' . $sidebarGroup->id;
                    $isGroupActive = $isSidebarServicesOpen && $sidebarGroup->services->contains(fn ($s) => (int) $s->id === (int) $currentRouteServiceId);
                @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $isGroupActive ? 'active' : '' }}" href="#"
                        data-toggle="collapse" aria-expanded="{{ $isGroupActive ? 'true' : 'false' }}"
                        data-target="#{{ $groupCollapseId }}" aria-controls="{{ $groupCollapseId }}">
                        <i class="fas fa-fw fa-folder"></i> {{ $sidebarGroup->name }}
                    </a>
                    <div id="{{ $groupCollapseId }}"
                        class="collapse submenu {{ $isGroupActive ? 'show' : '' }}">
                        <ul class="nav flex-column">
                            @forelse ($sidebarGroup->services as $sidebarService)
                                @include('layouts.sidebars._service-item', [
                                    'sidebarService' => $sidebarService,
                                    'isAdminSidebar' => $isAdminSidebar,
                                    'isSidebarServicesOpen' => $isSidebarServicesOpen,
                                    'currentRouteServiceId' => $currentRouteServiceId,
                                ])
                            @empty
                                <li class="nav-item">
                                    <span class="nav-link text-muted small" style="cursor: default;">No services in this group</span>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </li>
            @endif
        @endforeach
    @endif

    @if (isset($sidebarUngroupedServices) && $sidebarUngroupedServices->isNotEmpty())
        @php
            $isUngroupedActive = $isSidebarServicesOpen && $sidebarUngroupedServices->contains(fn ($s) => (int) $s->id === (int) $currentRouteServiceId);
            $ungroupedSidebarLabel = $hasNonEmptyGroups ? 'Ungrouped Services' : 'All Services';
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ $isUngroupedActive ? 'active' : '' }}" href="#"
                data-toggle="collapse" aria-expanded="{{ $isUngroupedActive ? 'true' : 'false' }}"
                data-target="#submenu-sidebar-services" aria-controls="submenu-sidebar-services">
                <i class="fas fa-fw fa-concierge-bell"></i> {{ $ungroupedSidebarLabel }}
            </a>
            <div id="submenu-sidebar-services"
                class="collapse submenu {{ $isUngroupedActive ? 'show' : '' }}">
                <ul class="nav flex-column">
                    @foreach ($sidebarUngroupedServices as $sidebarService)
                        @include('layouts.sidebars._service-item', [
                            'sidebarService' => $sidebarService,
                            'isAdminSidebar' => $isAdminSidebar,
                            'isSidebarServicesOpen' => $isSidebarServicesOpen,
                            'currentRouteServiceId' => $currentRouteServiceId,
                        ])
                    @endforeach
                </ul>
            </div>
        </li>
    @endif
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
