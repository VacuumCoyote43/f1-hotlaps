@extends('layouts.app')
@vite(['resources/sass/login.scss'])

@section('content')

@if(!$isMobile)
    <video autoplay loop id="video-background" muted>
        <source src="{{asset('video/f1_bg.mp4')}}" type="video/mp4">
        Tu navegador no soporta la reproducción de video.
    </video>
@endif
{{-- login.css is in resources --}}
<div class="icon-img">
    <img src="{{asset('img/logo.png')}}" alt="">
</div>
<div id="root">
    <div class="d-flex flex-column m-auto" style="max-width: 40rem;">
        @foreach ($errors->all() as $error)
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>{{$error}}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endforeach
    </div>
    <div class="bg-cover flex-center">
        <!-- login container -->
        <div class="login-contain">

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="login-form">
                    <div class="form-element">
                        <span class="login-label">Nombre de usuario</span>
                        <input id="name" type="text" name="name" type="text"
                            class="form-input text"/>
                    </div>
                    <div class="form-element">
                        <span class="login-label">Correo electronico</span>
                        <input id="email" type="text" name="email" type="text"
                            class="form-input text"/>
                    </div>
                    <div class="form-element">
                        <span class="login-label">Dorsal</span>
                        <input id="dorsal" type="text" name="dorsal" type="text"
                            class="form-input text"/>
                    </div>
                    <div class="form-element">
                        <span class="login-label">Password</span>
                        <input id="password" type="password" @error('password') is-invalid @enderror name="password"
                            class="form-input text" />
                    </div>
                    <div class="form-element">
                        <span class="login-label">Confirmar password</span>
                        <input id="password_confirmation" type="password" @error('password') is-invalid @enderror name="password_confirmation"
                            class="form-input text" />
                    </div>
                    <div class="form-element">
                        <button type="submit" class="form-input button">
                            {{ __('Register') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('vite-script')

<script>
    $('#video-background').attr('volume', '0.23');
</script>


@endsection
