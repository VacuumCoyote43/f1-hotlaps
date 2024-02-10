@extends('layouts.app')
@vite(['resources/sass/login.scss'])

@section('content')

{{-- login.css is in resources --}}
<div class="icon-img">
    <img src="{{asset('img/logo.png')}}" alt="">
</div>
<div id="root">
    {{-- si da error el login --}}

    <div class="bg-cover flex-center">
        <!-- login container -->
        <div class="login-contain">

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="login-form">
                    <div class="form-element">
                        <span class="login-label">Username</span>
                        <input id="email" type="text" name="email" type="text"
                            class="form-input text"/>
                    </div>
                    <div class="form-element">
                        <span class="login-label">Password</span>
                        <input id="password" type="password" @error('password') is-invalid @enderror name="password"
                            class="form-input text" />
                    </div>
                    <div class="form-element d-flex flex-column">
                        <button type="submit" class="form-input button">
                            {{ __('Login') }}
                        </button>
                        {{-- forgot password --}}
                        <a href="{{ route('password.request') }}" class="form-input button">
                            {{ __('Forgot Your Password?') }}
                        </a>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('vite-script')
@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{$errors->first()}}',
        })
    </script>
@endif


@endsection
