@extends('layouts.app')

@section('page-title', 'Edit Dynamic Service - ')

@section('css')
<style>
    .form-control option {
        background: #191E3A;
        color: #ffffff;
    }
    .form-control {
        color: #e2e8f0;
    }
    .form-control::placeholder {
        color: #8a94ad;
    }
</style>
@endsection

@section('main-content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h3 class="mb-0 text-white"><i class="fa fa-edit mr-2"></i>Edit Service: {{ $service->name }}</h3>
                <div class="d-flex" style="gap: 8px;">
                    <a href="{{ route('admin.services.submissions', $service->id) }}" class="btn btn-sm btn-outline-info">
                        <i class="fa fa-inbox mr-1"></i> Submissions
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="fa fa-list mr-1"></i> Manage Services
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1">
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
