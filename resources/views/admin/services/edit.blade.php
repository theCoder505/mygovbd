@extends('layouts.app')

@section('page-title', 'Edit Dynamic Service - ')

@section('css')
@include('services._light-theme')
@endsection

@section('main-content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="mb-0 text-dark"><i class="fa fa-edit text-primary mr-2"></i>Edit Service: {{ $service->name }}</h3>
                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <a href="{{ route('admin.services.submissions', $service->id) }}" class="btn btn-sm btn-submissions-dark">
                        <i class="fa fa-inbox mr-1"></i> Submissions
                    </a>
                    @if (request('return_to') === 'group')
                        <a href="{{ $service->service_group_id ? route('admin.service-groups.show', $service->service_group_id) : route('admin.service-groups.ungrouped') }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-arrow-left mr-1"></i> Back to Group
                        </a>
                    @endif
                    <a href="{{ route('admin.service-groups.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-folder-open mr-1"></i> Manage Groups
                    </a>
                </div>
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

                <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.services._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
