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
