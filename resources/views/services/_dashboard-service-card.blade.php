<div class="col-md-4 mb-3">
    <div class="p-3 rounded h-100 d-flex flex-column justify-content-between" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12);">
        <div class="d-flex align-items-center mb-2" style="gap: 12px;">
            @if ($svc->icon_path)
                <img src="{{ service_media_url($svc->icon_path) }}" alt="{{ $svc->name }}" style="width: 42px; height: 42px; object-fit: cover; border-radius: 8px;">
            @else
                <span class="d-inline-flex align-items-center justify-content-center rounded" style="width: 42px; height: 42px; background: rgba(89,105,255,0.2); color: #8ea0ff; border: 1px solid rgba(89,105,255,0.35);">
                    <i class="{{ $svc->resolvedIconClass() }}"></i>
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
