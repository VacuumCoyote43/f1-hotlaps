<div class="card bg-dark text-white d-flex justify-content-center competicion-element my-1">
    <div class="row p-2">
        <div class="col-12 d-flex justify-content-between">
            <h1>{{$competicion->nombre}}</h1>
            <div>
                <a href="{{route('competiciones.show', $competicion->id)}}" class="btn btn-primary btn-sm my-auto me-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-right" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l14 0" />
                        <path d="M13 18l6 -6" />
                        <path d="M13 6l6 6" />
                    </svg>
                </a>
                @if($propietario)
                    <a href="{{route('competiciones.edit', $competicion->id)}}" class="btn btn-warning btn-sm my-auto ms-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 15l8.385 -8.415a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3z" />
                            <path d="M16 5l3 3" />
                            <path d="M9 7.07a7 7 0 0 0 1 13.93a7 7 0 0 0 6.929 -6" />
                        </svg>
                    </a>
                @endif
            </div>

        </div>
        <div class="col-3">
            <p>Intentos en libres: {{$competicion->intentos_libres}}</p>
        </div>
        <div class="col-3">
            <p>Número de tandas: {{$competicion->tandas}}</p>
        </div>
        <div class="col-3">
            <p>Intentos por tanda: {{$competicion->intentos}}</p>
        </div>
        <div class="col-3">
            <a class="mostrarParticipantes nav-link" data-id="{{$competicion->id}}">Participantes: {{$competicion->participantes()->count()}}</a>
        </div>
    </div>
</div>

