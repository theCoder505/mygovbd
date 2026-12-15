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
                <i class="{{ $sidebarService->resolvedIconClass() }}" style="font-size: 13px; margin: 0;"></i>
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
