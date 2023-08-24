@extends('layouts.app')
@vite(['resources/sass/login.scss'])
@section('content')
{{-- login.css is in resources --}}
<div class="icon-img">
    <img src="{{asset('img/logo.png')}}" alt="">
</div>
<div id="root">

    <div class="bg-cover flex-center">
        <!-- login container -->
        <div class="login-contain">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">
                <div class="login-form">
                    <div class="form-element">
                        <span class="login-label">Email</span>
                        <input id="email" type="email" class="form-input text @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                    </div>
                    <div class="form-element">
                        <span class="login-label">Password</span>
                        <input id="password" type="password" class="form-input text @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    </div>
                    <div class="form-element">
                        <span class="login-label">Password</span>
                        <input id="password-confirm" type="password" class="form-input text" name="password_confirmation" required autocomplete="new-password">
                    </div>
                    <div class="form-element d-flex flex-column">
                        <button type="submit" class="form-input button">
                            {{ __('Reset Password') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
