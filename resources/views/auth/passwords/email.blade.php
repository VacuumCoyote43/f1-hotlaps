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
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="login-form">
                    <div class="form-element">
                        <span class="login-label">Correo electrónico:</span>
                        <input id="email" type="text" name="email" type="text"
                            class="form-input text"/>
                    </div>
                    <div class="form-element d-flex flex-column">
                        <button type="submit" class="form-input button">
                            {{ __('Enviar enlace para restablecer la contraseña') }}
                        </button>
                        {{-- forgot password --}}
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
