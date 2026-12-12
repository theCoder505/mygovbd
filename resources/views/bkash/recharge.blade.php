@extends('layouts.app')

@section('main-content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-light">{{ __('Bkash Recharge') }}</div>

                <div class="card-body">
                    <div class="text-center" style="    background: white;
                    border-radius: 5px;
                    padding: 5px 0px;margin:5px 0px">
                       <img style="width:150px" src="{{asset('logo/bkash.png')}}">
                    </div>
                    <form method="POST" action="{{ route('bkash-create-payment') }}">
                        @csrf

                        <div class="row mb-3">

                            <div class="col-md-12  mb-3">
                                <label style="font-size:18px" for="amount" class="form-label">{{ __('Amount') }}</label>

                                <input style="font-size:18px" id="amount" type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount') }}" required autocomplete="amount" autofocus>

                                @error('amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }} TK</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <button style="font-size:18px" type="submit" class="btn btn-primary w-100">
                               {{ __('Checkout') }}
                                </button>
                            </div>
                        </div>


                    
                         
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
