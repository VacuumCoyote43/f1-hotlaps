<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- icon --}}
    <link rel="icon" href="{{asset('img/icon.ico')}}" type="image/png" sizes="16x16">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @if(str_contains(request()->url(),'competiciones'))
        <link rel="stylesheet" href="https://www.formula1.com/etc/designs/fom-website/libs.min.css">
    @endif

    @vite(['resources/sass/app.scss', 'resources/sass/footer.scss'])
    @yield('vite-css')
</head>
<body>
    @if(!$isMobile)
        <video autoplay loop id="video-background" muted>
            <source src="{{asset('video/bg.mp4')}}" type="video/mp4">
            Tu navegador no soporta la reproducción de video.
        </video>
    @else
        <img src="{{asset('img/screen-bg.jpg')}}" alt="" class="image-background">
    @endif
    <div class="loading-overlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
    @auth
        @include('layouts.navbar')
    @endauth
    <div id="app">
        <main>

            <div class="mt-4 app-content">
                @yield('content')
            </div>
        </main>
    </div>
    @include('layouts.footer')
    {{-- <div class="d-none">
        <audio controls autoplay>
            <source src="{{asset('sounds/f1_theme.mp3')}}" type="audio/mp3">
                Tu navegador no soporta audio HTML5.
        </audio>
    </div> --}}
</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@vite(['resources/js/app.js'])
@vite(['resources/js/comun.js'])

@yield('vite-script')
