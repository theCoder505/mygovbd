@extends('layouts.app')

@section('main-content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">{{ __('Define the cost of per file') }}</div>

                <div class="card-body">
                  
                    <form method="POST" action="{{ route('setting.store') }}">
                        @csrf

                        <div class="row mb-3">

                            <div class="col-md-12  mb-3">
                                <label style="font-size:18px" for="amount" class="form-label">{{ __('Cost of per File') }}</label>

                                <input value="{{ @$setting->amount }}" style="font-size:18px" id="amount" type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount') }}" required autocomplete="amount" autofocus>

                                @error('amount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }} TK</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <button style="font-size:18px" type="submit" class="btn btn-primary w-100">
                               {{ __('Save') }}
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
