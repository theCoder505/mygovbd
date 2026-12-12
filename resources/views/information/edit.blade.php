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
        <div class="row">
            <div class=" col-lg-12 col-md-12 col-sm-12 col-12 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark  text-center">
                        <h2 class="mb-0 text-white"> Add Information</h2>

                    </div>
                    <div class="card-body mt-5">
                        <form action="{{ route('information.update', Crypt::encrypt($information->id)) }}" method='post'>
                            @method('put')
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="row">
                                        <h2 class="ml-2 mb-4">Beneficiary Information</h2>
                                        <div class="col-sm-12 mb-3">
                                            <label for="certificate_no" class="text-capitalize">Certificate No <span
                                                class="text-danger">*</span></label>
                                            <input required type="text" name="certificate_no"
                                                class="form-control @error('certificate_no') is-invalid @enderror "
                                                value="{{ $information->certificate_no }}" id="certificate_no">
                                            @error('certificate_no')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="nid" class="text-capitalize">National ID </label>
                                            <input {{auth()->user()->role!=1?'readonly':''}}  type="text" name="nid"
                                                class="form-control @error('nid') is-invalid @enderror "
                                                value="{{ $information->nid }}" id="nid">
                                            @error('nid')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="col-sm-12 mb-3">
                                            <label for="birth_certificate" class="text-capitalize">Birth Certificate No </label>
                                            <input {{auth()->user()->role!=1?'readonly':''}} type="text" name="birth_certificate"
                                                class="form-control @error('birth_certificate') is-invalid @enderror " value="{{ $information->birth_certificate }}"
                                                id="birth_certificate">
                                            @error('birth_certificate')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="passport" class="text-capitalize">Passport No</label>
                                            <input {{auth()->user()->role!=1?'readonly':''}} type="text" name="passport"
                                                class="form-control @error('passport') is-invalid @enderror "
                                                value="{{ $information->passport }}" id="passport">
                                            @error('passport')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="nationality" class="text-capitalize"> Nationality <span
                                                    class="text-danger">*</span></label>
                                            <input required type="text" name="nationality"
                                                class="form-control @error('nationality') is-invalid @enderror "
                                                value="{{ $information->nationality }}" id="nationality">
                                            @error('nationality')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="name" class="text-capitalize"> Name <span
                                                    class="text-danger">*</span></label>
                                            <input required type="text" name="name"
                                                class="form-control @error('name') is-invalid @enderror "
                                                value="{{ $information->name }}" id="name">
                                            @error('name')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="dob" class="text-capitalize"> Date of birth<span
                                                    class="text-danger">*</span></label>
                                            <input {{auth()->user()->role!=1?'readonly':''}} required type="text" name="dob"
                                                class="form-control @error('dob') is-invalid @enderror "
                                                value="{{ $information->dob }}" id="dob">
                                            @error('dob')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="gender_id" class="text-capitalize"> gender<span
                                                    class="text-danger">*</span></label>
                                            <select name="gender_id" class="form-control @error('gender_id') is-invalid @enderror "
                                                id="gender_id">

                                                <option disabled hidden selected value=""> Select Gender</option>
                                                @foreach ($genders as $gender)
                                                    <option {{ $information->gender_id == $gender->id ? 'selected' : '' }}
                                                        value="{{ $gender->id }}">{{ $gender->gender }}</option>
                                                @endforeach
                                            </select>
                                            @error('gender')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <h2 class="ml-2 mb-4">Vaccination Details</h2>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="date_of_dose1" class="text-capitalize"> Date of Vaccination (Dose 1)<span
                                                    class="text-danger">*</span></label>
                                            <input required type="text" name="date_of_dose1"
                                                class="form-control @error('date_of_dose1') is-invalid @enderror "
                                                value="{{ $information->date_of_dose1 }}" id="date_of_dose1">
                                            @error('date_of_dose1')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="name_of_dose1" class="text-capitalize"> Name of Vaccine (Dose 1)<span
                                                    class="text-danger">*</span></label>
                                            <select name="name_of_dose1"
                                                class="form-control @error('name_of_dose1') is-invalid @enderror "
                                                id="name_of_dose1">
                                                <option disabled hidden selected value=""> Select Dose Name</option>
                                                @foreach ($vaccines as $vaccine)
                                                    <option {{ $information->name_of_dose1 == $vaccine->id ? 'selected' : '' }}
                                                        value="{{ $vaccine->id }}">{{ $vaccine->v_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('name_of_dose1')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="date_of_dose2" class="text-capitalize"> Date of Vaccination (Dose 2)<span
                                                    class="text-danger">*</span></label>
                                            <input required type="text" name="date_of_dose2"
                                                class="form-control @error('date_of_dose2') is-invalid @enderror "
                                                value="{{ $information->date_of_dose2 }}" id="date_of_dose2">
                                            @error('date_of_dose2')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="name_of_dose2" class="text-capitalize">Name of Vaccine (Dose 2)<span
                                                    class="text-danger">*</span></label>
                                            <select name="name_of_dose2"
                                                class="form-control @error('name_of_dose2') is-invalid @enderror "
                                                id="name_of_dose2">

                                                <option disabled hidden selected value=""> Select Dose Name</option>
                                                @foreach ($vaccines as $vaccine)
                                                    <option {{ $information->name_of_dose2 == $vaccine->id ? 'selected' : '' }}
                                                        value="{{ $vaccine->id }}">{{ $vaccine->v_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('name_of_dose2')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="date_of_dose3" class="text-capitalize">Date of Vaccination (Dose 3)</label>
                                            <input  type="text" name="date_of_dose3"
                                                class="form-control @error('date_of_dose3') is-invalid @enderror "
                                                value="{{ $information->date_of_dose3 }}" id="date_of_dose3">
                                            @error('date_of_dose3')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="name_of_dose3" class="text-capitalize">Name of Vaccine (Dose 3)</label>
                                            <select name="name_of_dose3"
                                                class="form-control @error('name_of_dose3') is-invalid @enderror "
                                                id="name_of_dose3">

                                                <option  value=""> Select Dose Name</option>
                                                @foreach ($vaccines as $vaccine)
                                                    <option {{ $information->name_of_dose3 == $vaccine->id ? 'selected' : '' }}
                                                        value="{{ $vaccine->id }}">{{ $vaccine->v_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('name_of_dose3')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="hospital_id" class="text-capitalize"> Vaccination Center<span
                                                    class="text-danger">*</span></label>
                                            <select name="hospital_id"
                                                class="select2 form-control @error('hospital_id') is-invalid @enderror "
                                                value="{{ old('hospital_id') }}" id="hospital_id">

                                                <option disabled hidden selected value=""> Select Hospital Name</option>
                                                @foreach ($hospitals as $hospital)
                                                    <option {{ $information->hospital_id == $hospital->id ? 'selected' : '' }}
                                                        value="{{ $hospital->id }}">{{ $hospital->hospital_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('hospital_id')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class=" col-sm-12 mb-3">
                                            <label for="total_dose" class="text-capitalize"> Total Doses Given <span
                                                    class="text-danger">*</span></label>
                                            <input required type="number" min="1" max="3" 
                                                name="total_dose" class="form-control @error('total_dose') is-invalid @enderror "
                                                value="{{ $information->total_dose }}" id="total_dose">
                                            @error('total_dose')
                                                <span class="text-danger"> {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right my-3">
                                <button type="submit" class="btn   btn-secondary"> Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".select2").select2();
        });
    </script>
@endsection
