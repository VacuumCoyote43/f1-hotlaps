<div class="px-3 py-2 bg-dark text-white navbar-element">
    <div class="icono-app">
        {{-- icon --}}
        <img src="{{asset('img/logo.png')}}" alt="">
    </div>
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-center">
            <ul class="nav col-12 col-lg-auto my-2 justify-content-center my-md-0 text-small">
                <li>
                    <a href="{{route('home')}}" class="nav-link d-flex flex-column align-items-center">
                        @include('icons.home', ['color' => '#ff4500', 'width' => '44', 'height' => '44'])
                        Inicio
                    </a>
                </li>
                <li>
                    <a href="{{route('users.index')}}" class="nav-link d-flex flex-column align-items-center">
                        @include('icons.user-circle', ['color' => '#ff4500', 'width' => '44', 'height' => '44'])
                        Perfil
                    </a>
                </li>
                <li>
                    <a href="{{route('competiciones.index', ['tipo' => 1])}}" class="nav-link d-flex flex-column align-items-center">
                        @include('icons.square-f1', ['color' => '#ff4500', 'width' => '44', 'height' => '44'])
                        Competiciones
                    </a>
                </li>
                <li>
                    <a href="{{route('circuitos.index')}}" class="nav-link d-flex flex-column align-items-center">
                        @include('icons.road', ['color' => '#ff4500', 'width' => '44', 'height' => '44'])
                        Circuitos
                    </a>
                </li>
                @if($user_admin->es_admin)
                    <li>
                        <a href="{{route('users.listado')}}" class="nav-link d-flex flex-column align-items-center">
                            @include('icons.users', ['color' => '#ff4500', 'width' => '44', 'height' => '44'])
                            Usuarios
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</div>
