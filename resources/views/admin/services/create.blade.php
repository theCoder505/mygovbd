@extends('layouts.app')

@section('page-title', 'Create Dynamic Service - ')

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
                <h3 class="mb-0 text-white"><i class="fa fa-plus-circle mr-2"></i>Create New Dynamic Service</h3>
                <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-light">
                    <i class="fa fa-list mr-1"></i> Manage Services
                </a>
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

                <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.services._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
