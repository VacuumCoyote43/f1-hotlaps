<div id="listado-circuitos" class="mx-1">
    <table>
    @foreach ($competicion->circuitos as $circuito)

        <tr class="content-circuit mb-2 p-3">
            <td class="align-items-center circuit-map">
                <img src="/storage/circuitos/{{$circuito->mapa}}" alt="">
            </td>
            <td class="d-flex text-center align-items-center info-circuito">
                <div class="info">
                    <p class="nombre">{{$circuito->nombre}}</p>
                    <p class="pais">{{$circuito->pais}}</p>
                    @if (count($circuito->resultados) == 0)
                        <p class="estado">Abierto</p>
                    @else
                        <p class="winner"><strong>Ganador:</strong> {{$circuito->resultados[0]->name}}</p>
                        <p class="best-lap"><strong>Mejor vuelta:</strong> {{$circuito->resultados[0]->tiempo}}</p>
                    @endif
                </div>
                <div class="opt-circuito">
                    @php
                        $participa = false;
                        foreach ($competicion->users as $participante) {
                            if ($participante->id == $user_admin->id) {
                                $participa = true;
                            }
                        }
                    @endphp
                    @if (count($circuito->resultados) == 0 && ($user_admin->es_admin || $participa || $user_admin->id == $competicion->user_id))
                        <a href="{{route('circuitos.sesion', ['cicuito_id' => $circuito->id, 'competicion_id' =>  $competicion->id])}}" class="btn btn-sm btn-secondary">@include('icons.road', ['color' => '#ff2825', 'width' => 34 , 'height' => 34 ])</a>
                    @endif
                    <a class="btn btn-sm btn-success ver-resultados" data-circuito="{{$circuito->id}}" data-competicion="{{$circuito->competicion[0]->id}}">@include('icons.results', ['color' => '#ffffff', 'width' => 34 , 'height' => 34])</a>
                </div>
            </td>
        </tr>
    @endforeach
    </table>
</div>
