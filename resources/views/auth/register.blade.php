@extends('auth.auth-layout')
@section('page-title', 'Register - Online Sales And Expanse Management')
@section('form-title', 'Please enter your user information.')
@section('auth-content')
<style>
    .splash-container {
    width: 100%;
    max-width: 500px !important;
    padding: 15px;
    margin: auto;
}
</style>
    <div class="card-body">

        <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group mb-3">
                    <input id="name" type="text" class="form-control  @error('name') is-invalid @enderror"
                        name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                        placeholder="Enter Name">
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
{{-- 
                <div class="form-group mb-3">
                    <input id="phone" type="text" class="form-control  @error('phone') is-invalid @enderror"
                        phone="phone" value="{{ old('phone') }}" required autocomplete="phone" autofocus
                        placeholder="Enter phone">
                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div> --}}

                <div class="form-group mb-3">
                    <input id="email" type="email" class="form-control  @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                        placeholder="Enter Email Address">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password" placeholder="Password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <input id="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                        name="password_confirmation" required autocomplete="current-password" placeholder="Confirm password">

                    @error('password_confirmation')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

             <div class="d-flex justify-content-between">
                <div class="form-group">
                    <label class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}> <span class="custom-control-label">Remember Me</span>
                    </label>
                </div>
                <div class="form-group">
                    <label class="custom-control custom-checkbox">
                        <a class="text-light" href="{{route('conversation.index')}}">Do you need help?</a>
                 </label>
                </div>
             </div>
             
                <button type="submit" class="btn btn-primary btn-lg btn-block">Sign Up</button>
          
                <div style="font-size: 16px" class="text-center mt-2">Do you have account?  <a style="text-decoration: underline;color:rgb(255, 0, 0)" href="{{route('login')}}">Sign In</a></div>
               
             
            </form>
    </div> 
@endsection
