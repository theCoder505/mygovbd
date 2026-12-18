<li class="nav-item ">
    <a class="nav-link {{ request()->route()->getName() == '' ? 'active' : '' }} " href="/"><i
            class="fa fa-fw fa-user-circle"></i>Dashboard</a>
</li>

@if (auth()->user()->role == 1)
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.services.results.*') ? 'active' : '' }}"
            href="{{ route('admin.services.results.index', ['status' => 'Pending']) }}">
            <i class="fas fa-fw fa-inbox"></i>Service Results
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.service-groups.index') ? 'active' : '' }}"
            href="{{ route('admin.service-groups.index') }}">
            <i class="fas fa-fw fa-folder-open"></i>Manage Groups
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.service-groups.create') ? 'active' : '' }}"
            href="{{ route('admin.service-groups.create') }}">
            <i class="fas fa-fw fa-folder-plus"></i>Create Group
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.services.create') ? 'active' : '' }}"
            href="{{ route('admin.services.create') }}">
            <i class="fas fa-fw fa-plus-circle"></i>Create Service
        </a>
    </li>
@endif




@if (auth()->check() && ((isset($sidebarServiceGroups) && $sidebarServiceGroups->count() > 0) || (isset($sidebarUngroupedServices) && $sidebarUngroupedServices->count() > 0)))
    @php
        $isAdminSidebar = (int) auth()->user()->role === 1;
        $isSidebarServicesOpen = request()->routeIs('services.show', 'admin.services.submissions*', 'admin.services.edit');
        $currentRouteService = request()->route('service');
        $currentRouteServiceId = is_object($currentRouteService) ? $currentRouteService->id : $currentRouteService;
        $currentRouteGroup = request()->route('serviceGroup');
        $currentRouteGroupId = is_object($currentRouteGroup)
            ? $currentRouteGroup->id
            : ($currentRouteGroup ?: (request()->routeIs('admin.services.create') ? request('group_id') : null));
        $visibleSidebarGroups = isset($sidebarServiceGroups)
            ? $sidebarServiceGroups->filter(fn ($g) => $isAdminSidebar || ($g->is_active && $g->services->isNotEmpty()))
            : collect();
        $hasVisibleGroups = $visibleSidebarGroups->contains(fn ($g) => $g->services->isNotEmpty());
    @endphp

    @foreach ($visibleSidebarGroups as $sidebarGroup)
        @php
            $groupCollapseId = 'submenu-service-group-' . $sidebarGroup->id;
            $isViewingThisGroup = request()->routeIs('admin.service-groups.show') && (int) $currentRouteGroupId === (int) $sidebarGroup->id;
            $isCreatingInThisGroup = request()->routeIs('admin.services.create') && (int) $currentRouteGroupId === (int) $sidebarGroup->id;
            $hasActiveServiceInGroup = $isSidebarServicesOpen && $sidebarGroup->services->contains(fn ($s) => (int) $s->id === (int) $currentRouteServiceId);
            $isGroupActive = $isViewingThisGroup || $isCreatingInThisGroup || $hasActiveServiceInGroup;
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ $isGroupActive ? 'active' : '' }}" href="#"
                data-toggle="collapse" aria-expanded="{{ $isGroupActive ? 'true' : 'false' }}"
                data-target="#{{ $groupCollapseId }}" aria-controls="{{ $groupCollapseId }}">
                @if ($sidebarGroup->icon_path)
                    <img src="{{ service_media_url($sidebarGroup->icon_path) }}"
                        alt="{{ $sidebarGroup->name }}"
                        style="width: 18px; height: 18px; object-fit: cover; border-radius: 4px; margin-right: 8px; vertical-align: middle;"> {{ $sidebarGroup->name }}
                @else
                    <i class="{{ $sidebarGroup->sidebarIconClass() }}"></i> {{ $sidebarGroup->name }}
                @endif
                @if ($isAdminSidebar && !$sidebarGroup->is_active)
                    <span class="badge badge-danger ml-2" style="position: static; right: auto; font-size: 10px; padding: 2px 5px;">Hidden</span>
                @endif
            </a>
            <div id="{{ $groupCollapseId }}"
                class="collapse submenu {{ $isGroupActive ? 'show' : '' }}">
                <ul class="nav flex-column">
                    @if ($isAdminSidebar)
                        <li class="nav-item">
                            <a class="nav-link {{ $isViewingThisGroup ? 'active' : '' }}"
                                href="{{ route('admin.service-groups.show', $sidebarGroup->id) }}">
                                <i class="fas fa-fw fa-sliders-h"></i> Manage Group
                            </a>
                        </li>
                    @endif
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
    @endforeach

    @if (isset($sidebarUngroupedServices) && $sidebarUngroupedServices->isNotEmpty())
        @php
            $isViewingUngrouped = request()->routeIs('admin.service-groups.ungrouped');
            $isUngroupedActive = $isViewingUngrouped || ($isSidebarServicesOpen && $sidebarUngroupedServices->contains(fn ($s) => (int) $s->id === (int) $currentRouteServiceId));
            $ungroupedSidebarLabel = $hasVisibleGroups ? 'Other Services' : 'Services';
        @endphp
        <li class="nav-item">
            <a class="nav-link {{ $isUngroupedActive ? 'active' : '' }}" href="#"
                data-toggle="collapse" aria-expanded="{{ $isUngroupedActive ? 'true' : 'false' }}"
                data-target="#submenu-sidebar-services" aria-controls="submenu-sidebar-services">
                <i class="fas fa-fw fa-folder"></i> {{ $ungroupedSidebarLabel }}
            </a>
            <div id="submenu-sidebar-services"
                class="collapse submenu {{ $isUngroupedActive ? 'show' : '' }}">
                <ul class="nav flex-column">
                    @if ($isAdminSidebar)
                        <li class="nav-item">
                            <a class="nav-link {{ $isViewingUngrouped ? 'active' : '' }}"
                                href="{{ route('admin.service-groups.ungrouped') }}">
                                <i class="fas fa-fw fa-sliders-h"></i> Manage Group
                            </a>
                        </li>
                    @endif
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
