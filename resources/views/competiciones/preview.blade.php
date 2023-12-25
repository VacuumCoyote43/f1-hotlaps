
<div class="card bg-dark text-white d-flex justify-content-center competicion-element my-1">
    <div class=" row p-2 competicion-info">
        <div class="col-12 d-flex justify-content-between mb-2">
            <h1>{{$competicion->nombre}}</h1>
            <div class="opt-competicion">
                <a href="{{route('competiciones.show', $competicion->id)}}" class="btn btn-primary btn-sm my-auto mb-1">
                    @include('icons.arrow-right', ['color' => '#ffffff'])
                </a>
                @if($propietario)
                    <a href="{{route('competiciones.edit', $competicion->id)}}" class="btn btn-warning btn-sm my-auto">
                        @include('icons.edit-circle', ['color' => '#ffffff'])
                    </a>
                @endif
            </div>

        </div>
        <div class="col-6 col-sm-6 col-md-3 col-lg-3">
            <p>Int. en libres: {{$competicion->intentos_libres}}</p>
        </div>
        <div class="col-6 col-sm-6 col-md-3 col-lg-3">
            <p>Nº de tandas: {{$competicion->tandas}}</p>
        </div>
        <div class="col-6 col-sm-6 col-md-3 col-lg-3">
            <p>Int. por tanda: {{$competicion->intentos}}</p>
        </div>
        <div class="col-6 col-sm-6 col-md-3 col-lg-3">
            <a class="mostrarParticipantes text-white" data-id="{{$competicion->id}}">Participantes: {{$competicion->users()->count()}}</a>
        </div>
    </div>
    <div class="tags-list">
        @foreach ($competicion->tags as $tag)
            <a href="{{route('competiciones.index', ['tipo' => 3, 'tags' => [$tag->id]])}}">
                <span class="badge tag">{{$tag->name}}</span>
            </a>
        @endforeach
        <a href="{{route('competiciones.index', ['tipo' => 3, 'vehiculos_id' => [$competicion->vehiculo_id]])}}">
            <span class="badge tag vehiculo">{{@$competicion->vehiculo->modelo}}</span>
        </a>
        <a href="{{route('competiciones.index', ['tipo' => 3, 'juegos_id' => [$competicion->juego_id]])}}">
            <span class="badge tag vehiculo">{{@$competicion->juego->nombre}}</span>
        </a>
    </div>
</div>

