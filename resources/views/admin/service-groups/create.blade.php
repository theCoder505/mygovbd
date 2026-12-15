@extends('layouts.app')

@section('page-title', 'Create Service Group')

@section('css')
@include('services._light-theme')
@endsection

@section('main-content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0 text-dark">
                    <i class="fas fa-folder-plus text-primary mr-2"></i>Create Service Group
                </h3>
                <a href="{{ route('admin.service-groups.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-folder-open mr-1"></i> Manage Groups
                </a>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="text-danger small mb-3">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.service-groups.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="redirect_to" value="index">

                    <div class="mb-4">
                        <label class="form-label text-dark">Group Name <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. NID Services, Passport Services, Birth Registration"
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        @include('admin.partials._icon-picker-field', [
                            'pickerId' => 'createGroupIconPicker',
                            'label' => 'Group Icon (Font Awesome or Image, max 5MB)',
                            'iconClass' => \App\Models\ServiceGroup::DEFAULT_ICON_CLASS,
                            'defaultIconClass' => \App\Models\ServiceGroup::DEFAULT_ICON_CLASS,
                            'iconPath' => null,
                            'hint' => 'Default icon is kept automatically unless you select another Font Awesome icon or upload an image.',
                        ])
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark d-block">Group Visibility</label>
                        <div class="p-2 px-3 rounded light-surface d-flex align-items-center">
                            <div class="form-check mb-0">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       value="1"
                                       id="groupIsActive"
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label text-dark" for="groupIsActive">
                                    Visible to Users (Uncheck to hide this group from users)
                                </label>
                            </div>
                        </div>
                    </div>

                    @if ($services->count() > 0)
                        <div class="mb-4">
                            <label class="form-label text-dark">Assign Existing Services (Optional)</label>
                            <div class="p-3 rounded light-surface" style="max-height: 300px; overflow-y: auto;">
                                @foreach ($services as $svc)
                                    <div class="form-check py-1">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="service_ids[]"
                                               value="{{ $svc->id }}"
                                               id="assignService{{ $svc->id }}"
                                               @checked(in_array($svc->id, old('service_ids', [])))>
                                        <label class="form-check-label text-dark d-flex justify-content-between align-items-center" for="assignService{{ $svc->id }}">
                                            <span>
                                                <strong>{{ $svc->name }}</strong>
                                                @if ($svc->tagline)
                                                    <small class="text-muted">({{ $svc->tagline }})</small>
                                                @endif
                                            </span>
                                            <span class="badge {{ $svc->group ? 'badge-info' : 'badge-secondary' }}">
                                                {{ $svc->group ? 'Current: ' . $svc->group->name : 'Ungrouped' }}
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <small class="text-muted">You can also assign or create services inside this group later.</small>
                        </div>
                    @endif

                    <div class="d-flex justify-content-end" style="gap: 8px;">
                        <a href="{{ route('admin.service-groups.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-check mr-1"></i> Create Group
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@include('admin.partials._icon-picker-modal')
@endsection
