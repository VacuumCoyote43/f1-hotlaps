@extends('layouts.app')

@section('vite-css')
    @vite('resources/sass/competiciones.scss')
    @vite('resources/sass/circuit.scss')
    @vite('resources/sass/podio.scss')

@endsection

@section('content')
<div class="card bg-dark text-white">
    <div class="card-body">
        <div class="d-flex">
            <h1>@if(isset($create))Crear @else Editar @endif competicion</h1>
            {{-- icono dudas --}}
            <a class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#infoModalCompeticion">
                @include('icons.help-hexagon', ['color' => '#bf9b47', 'width' => '24', 'height' => '24'])
            </a>
        </div>

        <form id="form-competicion">
            @csrf
            {{-- hidden id --}}
            <input type="hidden" id="comp_id" name="id" value="{{@$competicion->id}}">
            <div class="mb-2 d-flex text-aling-center flex-column justify-content-center">
                <div class="form-group">
                    <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                        <input type="radio" class="btn-check" name="publica" id="es_publica" autocomplete="off" @if (@$competicion->publica == 1) checked @endif value="publica">
                        <label class="btn btn-outline-success" for="es_publica">Publica</label>

                        <input type="radio" class="btn-check" name="publica" id="es_privada" autocomplete="off" @if (@$competicion->publica != 1) checked @endif value="privada">
                        <label class="btn btn-outline-danger" for="es_privada">Privada</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-8 col-12 mb-3">
                    <div class="form-group">
                        <label for="nombre">Nombre de La competicion</label>
                        <input id="nombre" name="nombre" type="text"class=" form-control form-control-sm" placeholder="Nombre" value="{{@$competicion->nombre}}">
                    </div>
                </div>
                {{-- intentos en libres --}}
                <div class="col-6 col-sm-4 col-md-2 col-lg-3">
                    <div class="form-group">
                        <label for="intentos_libres">Int. en libres</label>
                        <input id="intentos_libres" name="intentos_libres" type="text"class=" form-control form-control-sm" placeholder="Intentos en libres" value="{{@$competicion->intentos_libres}}">
                    </div>
                </div>
                {{-- Tandas --}}
                <div class="col-6 col-sm-4 col-md-3 col-lg-3">
                    <div class="form-group">
                        <label for="tandas">Nº de tandas</label>
                        <input id="tandas" name="tandas" type="text"class=" form-control form-control-sm" placeholder="Tandas" value="{{@$competicion->tandas}}">
                    </div>
                </div>
                {{-- intentos en tandas --}}
                <div class="col-6 col-sm-4 col-md-2 col-lg-1">
                    <div class="form-group">
                        <label for="intentos">Nº de intentos</label>
                        <input id="intentos" name="intentos" type="text"class=" form-control form-control-sm" placeholder="Intentos" value="{{@$competicion->intentos}}">
                    </div>
                </div>
                {{-- participantes --}}
                <div class="col-6 col-sm-4 col-md-2 col-lg-1">
                    <div class="form-group">
                        <label for="participantes">Participantes</label>
                        <input id="participantes" name="participantes" type="text"class=" form-control form-control-sm" placeholder="participantes" value="{{@$competicion->participantes}}">
                    </div>
                </div>
                <div class="col-lg-2 col-md-8 col-12">
                    <div class="form-group">
                        <label for="vehiculo">Vehículo:</label>
                        <select id="vehiculo" style="width: 100%;" name="vehiculo_id" data-id="{{@$competicion->vehiculo_id}}" data-name="{{@$competicion->vehiculo->modelo}}">
                            @if(isset($competicion->vehiculo_id))
                                <option value="{{$competicion->vehiculo_id}}" selected>{{$competicion->vehiculo->modelo}}</option>
                            @endif
                        </select>
                      </div>
                </div>
                {{-- juegos --}}
                <div class="col-lg-2 col-md-8 col-12">
                    <div class="form-group">
                        <label for="juego">Juego:</label>
                        <select id="juego" style="width: 100%;" name="plataforma" data-id="{{@$competicion->juego_id}}">
                            @if(isset($competicion->juego_id))
                            <option value="{{$competicion->juego_id}}" selected>{{$competicion->juego->nombre}}</option>
                            @endif
                        </select>
                    </div>
                </div>
                {{-- tags --}}
                <div class="col-lg-2 col-md-8 col-12">
                    <div class="form-group">
                        <label for="tags">Tags:</label>
                        <select id="tags" style="width: 100%;" name="tags[]" multiple>
                            @if(isset($competicion->tags))
                                @foreach ($competicion->tags as $tag)
                                    <option value="{{$tag->id}}" selected>{{$tag->name}}</option>
                                @endforeach
                            @endif
                        </select>
                      </div>
                </div>
            </div>
            <div class="mt-5 ">
                <h3>Sistema de puntuación de pilotos</h3>
                <div class="row" id="listado-puntos">
                    @isset($competicion->puntos)
                        @include('competiciones.puntos', ['puntos' => json_decode($competicion->puntos) , 'participantes' => false])
                    @endisset
                </div>
            </div>
            <div class="mt-5">
                <button type="button" class="btn btn-primary" id="save">Guardar</button>
            </div>
            <hr>
            @if(!isset($create))
            <div class="mt-5">
                <div class="d-flex mb-3">
                    <h3>Listado de pilotos</h3>
                    <button type="button" class="btn btn-sm @if(empty($pilotos)) d-none @endif"  data-bs-toggle="tooltip" data-bs-placement="top" title="Añadir piloto" id="add_piloto">
                        @include('icons.circle-plus', ['color' => '#00abfb', 'width' => '24', 'height' => '24'])
                    </button>
                    <button type="button" class="btn btn-sm copy-btn"  data-bs-toggle="tooltip" data-bs-placement="top" data-link="{{route('competiciones.show', ['id' => $competicion->id, 'invitacion' => true])}}" title="Copiar link de invitacion" id="link_competicion">
                        @include('icons.link', ['color' => '#00abfb', 'width' => '24', 'height' => '24'])
                    </button>
                </div>
                <div class="my-2 mb-3 select-pilotos  d-none">
                    <div class="">
                        <label for="pilotos_select">Pilotos disponibles</label>
                        <select class="form-select" id="pilotos_select">
                            <option selected>Selecciona un piloto</option>
                            @foreach ($pilotos as $piloto)
                                <option value="{{$piloto->id}}">{{$piloto->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-success btn_add_piloto">Añadir piloto</button>
                    </div>
                </div>
                @include('competiciones.pilotos', ['pilotos' => $competicion->users, 'competicion' => $competicion])
            </div>
            <hr>
            <div class="mt-5">
                <div class="d-flex mb-3">
                    <h3>Listado de circuitos</h3>
                    <button type="button" class="btn btn-sm "  data-bs-toggle="tooltip" data-bs-placement="top" title="Añadir circuito" id="add_circuito">
                        @include('icons.circle-plus', ['color' => '#00b341', 'width' => '24', 'height' => '24'])
                    </button>
                    <button type="button" class="btn btn-sm @if(empty($circuitos)) d-none @endif"  data-bs-toggle="tooltip" data-bs-placement="top" title="Añadir circuito" id="add_circuito_exitente">
                        @include('icons.circle-plus', ['color' => '#00abfb', 'width' => '24', 'height' => '24'])
                    </button>
                </div>
                <div class="my-2 mb-3 select-circuitos d-none">
                    <div class="">
                        <label for="circuitos">Circuitos disponibles</label>
                        <select class="form-select" id="circuitos_select">
                            <option selected>Selecciona un circuito</option>
                            @foreach ($circuitos as $circuito)
                                <option value="{{$circuito->id}}">{{$circuito->nombre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-success btn_add_circuito">Añadir circuito</button>
                    </div>
                </div>
                @include('competiciones.circuitos', ['circuitos' => $competicion->circuitos, 'competicion' => $competicion])
            </div>
            <input type="hidden" id="id_competicion" value="{{$competicion->id}}">
            @endif
            @if(!empty($mensaje))
                <input type="hidden" id="mssg" value="{{$mensaje}}">
                <input type="hidden" id="comp_id" value="{{$competicion->id}}">
            @endif
        </form>
    </div>
</div>
@if(!isset($create))
    @include('competiciones.modal_crear_circuito', ['competicion_id' => $competicion->id])
    @include('competiciones.modal_result')
@endif
    @include('competiciones.info_modal_competicion')
@endsection

@section('vite-script')
    @vite(['resources/js/competiciones.js'])
@endsection

