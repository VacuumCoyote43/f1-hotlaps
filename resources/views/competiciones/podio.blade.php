<div class="leaderboard">
    <div class="f1-podium--top-positions" style="width:70%; @if(!isset($resultados[0])) display:none; @endif">
        <a class="f1-podium--position pos--2 d-none d-md-inline-block">
            <div class="driver-rank f1-bg--white">
                <i class="icon icon-slash-2 {{@$resultados[1]->team}}-color"></i>
                <div class="team-border {{@$resultados[1]->team}}-bg"></div>
                <picture class="driver-image">
                    <img data-src="/img/f1_src/max.avif" alt="M. VERSTAPPEN" class="lazy loaded" src="{{@$resultados[1]->src}}" data-was-processed="true">
                </picture>
            </div>
            <div class="driver-name f1-bg--gray6 f1-color--white f1-left d-none d-md-block">

                <span class="f1-podium--driver f1--xs">
                    {{-- <span class="f1-podium--name">Sergio</span> --}}
                    <span class="f1-podium--surname f1-uppercase">{{@$resultados[1]->name}}</span>
                </span>
            </div>
        </a>
        <a class="f1-podium--position pos--1 d-none d-md-inline-block">
            <div class="driver-rank f1-bg--white">
                <i class="icon icon-slash-1 {{@$resultados[1]->team}}-color"></i>
                <div class="team-border {{@$resultados[1]->team}}-bg"></div>
                <picture class="driver-image">
                    <img data-src="/img/f1_src/max.avif" alt="M. VERSTAPPEN" class="lazy loaded" src="{{@$resultados[0]->src}}" data-was-processed="true">
                </picture>
            </div>
            <div class="driver-name f1-bg--gray6 f1-color--white f1-left d-none d-md-block">

                <span class="f1-podium--driver f1--xs">
                    {{-- <span class="f1-podium--name"></span> --}}
                    <span class="f1-podium--surname f1-uppercase">{{@$resultados[0]->name}}</span>
                </span>
            </div>
        </a>


        <a class="f1-podium--position pos--3 d-none d-md-inline-block">
            <div class="driver-rank f1-bg--white">
                <i class="icon icon-slash-3 {{@$resultados[2]->team}}-color"></i>
                <div class="team-border {{@$resultados[2]->team}}-bg"></div>
                <picture class="driver-image">
                    <img data-src="/img/f1_src/max.avif" alt="M. VERSTAPPEN" class="lazy loaded" src="{{@$resultados[2]->src}}" data-was-processed="true">
                </picture>
            </div>
            <div class="driver-name f1-bg--gray6 f1-color--white f1-left d-none d-md-block">

                <span class="f1-podium--driver f1--xs">
                    {{-- <span class="f1-podium--name">Fernando</span> --}}
                    <span class="f1-podium--surname f1-uppercase">{{@$resultados[2]->name}}</span>
                </span>
            </div>
        </a>
    </div>
    <table class="table-container">
        @foreach ($resultados as $resultado)
        @php
        $podio_pos = $loop->index+1;
        $podio_class = '';

        if ($podio_pos == 1) {
        $podio_class = 'first';
        } elseif ($podio_pos == 2) {
        $podio_class = 'second';
        } elseif ($podio_pos == 3) {
        $podio_class = 'third';
        }
        @endphp
        <tr class="table-content driver mb-2">
            <td class="align-items-center ml">
                <span class="position {{$resultado->team}}">{{$loop->index+1}}</span>
                <div class="ms-3 driver-info">
                    {{-- <img class="img-fluid" src="{{$resultado->src}}" alt=""> --}}
                    <div class="driver-info-text">
                        <span class="driver-name"></span>
                        <span class="driver-surname">{{$resultado->name}}</span>
                        <span class="team">{{str_replace('_',' ',$resultado->team)}}</span>
                    </div>
                </div>
            </td>
            <td class="d-flex text-center align-items-center">
                <span class="points {{$podio_class}}">{{$resultado->puntos}} PTS</span>
            </td>
        </tr>
        @endforeach
    </table>
</div>
