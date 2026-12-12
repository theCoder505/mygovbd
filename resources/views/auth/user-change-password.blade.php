@php
    $info = true;
@endphp
@extends('layouts.app')
@section('css')
    <link href="{{ asset('assets/css/select2.css') }}" rel="stylesheet" />
    <style>
        label span {
            margin-left: 5px
        }
    </style>
@endsection

@section('main-content')
    <div class="ecommerce-widget">
        <div class="row justify-content-center">
            <div class=" col-lg-8 col-md-8 col-sm-12 col-12 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark d-flex justify-content-between">
                        <div class="align-items-center">
                            <h2 class="text-white text-center">Change Password</h2>
                        </div>

                    </div>
                    <div class="card-body mt-5">
                        <form action="{{ route('change-user-password.store',$user->id) }}" method='post'>
                            @csrf
                            <div class="row justify-content-center">
                                <div class="col-lg-">
                                    <div class="row">

                                        <div class="col-sm-12 mb-3">
                                            <label for="password" class="form-label">New Password <span
                                                        class="text-danger">*</span></label>
                                            <input required type="password" name="password"
                                                   class="form-control @error('password') is-invalid @enderror "id="password">
                                            @error('password')
                                            <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 mb-3">
                                            <label for="password_confirmation" class="text-capitalize">Confirmation Password <span
                                                        class="text-danger">*</span></label>
                                            <input  type="password" name="password_confirmation"
                                                    class="form-control @error('password_confirmation') is-invalid @enderror "
                                                    id="nid">
                                            @error('password_confirmation')
                                            <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end  my-3 ">

                                <button type="submit" class="btn   btn-primary "> Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

