@extends('layouts.app')


@section('vite-css')
    @vite('resources/sass/podio.scss')
    @vite('resources/sass/circuito.scss')
@endsection

@section('content')
    <div class="card bg-dark text-white">
        <div class="card-body">
            <div class="d-flex justify-content-center">
                <div class="text-center">
                    <h1>{{$circuito->competicion[0]->nombre}} - Ronda {{$circuito->id}}</h1>
                    <h1>{{$circuito->nombre}}</h1>
                </div>
            </div>
            <div class="row">
                <div class="tiempos col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="index-sesion">
                        <div class="libres">
                            <h3 class="titulo">Libres</h3>
                            @for($i = 1 ; $i <= $circuito->competicion[0]->intentos_libres ; $i++)
                                <a class="btn btn-warning btn-sm my-auto mb-1 btn-tab {{!$son_libres ? 'disabled' : ''}}" data-content="libres-{{$i}}" data-tanda="{{$son_libres}}" data-es_libre="true" data-circuito="{{$circuito->id}}" data-competicion="{{$circuito->competicion[0]->id}}" >
                                    @include('icons.arrow-right', ['color' => '#000000'])
                                    L {{$i}}
                                </a>
                            @endfor
                        </div>
                        <div class="tandas {{$son_libres ? 'd-none' : ''}}">
                            <h3 class="titulo">Tandas</h3>
                            @for($i = 1 ; $i <= $circuito->competicion[0]->tandas ; $i++)
                                <a class="btn btn-success btn-sm my-auto mb-1 btn-tab ms-1 {{($son_libres || ((isset($tanda_actual->tanda) ? $tanda_actual->tanda+1 : 1)) != $i) ? 'disabled' : ''}}" data-content="tanda-{{$i}}" data-es_libre="false" data-competicion="{{$circuito->competicion[0]->id}}"  data-circuito="{{$circuito->id}}" data-tanda="{{isset($tanda_actual->tanda) ? $tanda_actual->tanda+1 : 1}}">
                                    @include('icons.arrow-right', ['color' => '#ffff'])
                                    T {{$i}}
                                </a>
                            @endfor
                        </div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-success btn-sm ms-1 mt-2 ver-resultados" data-circuito="{{$circuito->id}}" data-competicion="{{$circuito->competicion[0]->id}}" type="button">
                            Ver tiempos @include('icons.results', ['color' => '#ffffff', 'width' => '44', 'height' => '44'])
                        </button>
                    </div>
                    <hr>
                    <div class="d-flex flex-column justify-content-center {{isset($fastter_lap) ? '' : 'd-none'}}"  id="fastter_lap_sesion">
                        <h3>V. rápida de la sesión</h3>
                        <div class="w-100 fastter-content">
                            <table class="table-container">
                                <tr class="table-content my-2 {{@$fastter_lap->user->piloto->team}}">
                                    <td>
                                        <span id="fastter_lap_sesion_name" class="driver-surname">{{@$fastter_lap->user->name}}</span>
                                    </td>
                                    <td class="d-flex flex-column align-items-center">
                                        <span id="fastter_lap_sesion_time" class="lap my-1 w-100 text-center ab_fastter">{{@$fastter_lap->tiempo}}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="registros mb-5 mt-2">
                        <div class="d-flex justify-content-start">
                            <button class="btn btn-success btn-sm {{!$tanda_actual && !$son_libres ? 'd-none' : ''}}" type="button" id="add_time">
                                Añadir registro
                            </button>
                            <button class="btn btn-danger ms-2 btn-sm {{!$tanda_actual && !$son_libres ? 'd-none' : ''}}" type="button" id="end_sesion" data-competicion="{{$circuito->competicion[0]->id}}" data-tanda="{{isset($tanda_actual->tanda) ? $tanda_actual->tanda+1 : 1}}" data-es_libre="{{$son_libres}}" data-circuito="{{$circuito->id}}">
                                Finalizar sesión
                            </button>
                            <button class="btn btn-info ms-2 btn-sm {{!$tanda_actual && !$son_libres ? '' : 'd-none'}}" type="button" id="save_sesion" data-competicion="{{$circuito->competicion[0]->id}}" data-tanda="{{$son_libres}}" data-es_libre="true" data-circuito="{{$circuito->id}}">
                                Guardar resultados
                            </button>

                        </div>

                        <div class="content-registros" id="leaderboard">

                        </div>
                    </div>
                </div>
                <div class="circuito col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <h1>{{$circuito->nombre}}</h1>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <img src="{{asset('storage/circuitos/'.$circuito->mapa)}}" alt="{{$circuito->nombre}}" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('circuitos.modal_registro', ['circuito_id' => $circuito->id, 'competicion_id' => $circuito->competicion[0]->id, 'users' => $circuito->competicion[0]->users, 'tanda' => !$tanda_actual ? -1 : $tanda_actual['tanda']+1 , 'es_libre' => !$son_libres ? 0 : $son_libres])
    @include('competiciones.modal_result')
@endsection

@section('vite-script')
    @vite(['resources/js/circuitos_sesion.js', 'resources/js/competiciones_show.js'])
@endsection
