@extends('layouts.app')

@section('vite-css')
    @vite('resources/sass/competiciones.scss')
    @vite('resources/sass/circuit.scss')
@endsection

@section('content')
<div class="card bg-dark text-white">
    <div class="card-body">
        <h1>Editar competicion</h1>

        <form id="form-competicion" >
            @csrf
            {{-- hidden id --}}
            <input type="hidden" name="id" value="{{@$competicion->id}}">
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
                <div class="col-3 col-sm-4 col-md-2 col-lg-2">
                    <div class="form-group">
                        <label for="intentos">Int.</label>
                        <input id="intentos" name="intentos" type="text"class=" form-control form-control-sm" placeholder="Intentos" value="{{@$competicion->intentos}}">
                    </div>
                </div>
                {{-- participantes --}}
                <div class="col-3 col-sm-4 col-md-2 col-lg-2">
                    <div class="form-group">
                        <label for="participantes">Participantes</label>
                        <input id="participantes" name="participantes" type="text"class=" form-control form-control-sm" placeholder="participantes" value="{{@$competicion->participantes}}">
                    </div>
                </div>
            </div>
            <div class="mt-5 ">
                <h3>Sistema de puntuación de pilotos</h3>
                <div class="row" id="listado-puntos">
                    @include('competiciones.puntos', ['puntos' => json_decode($competicion->puntos) , 'participantes' => false])
                </div>
            </div>
            <div class="mt-5">
                <button type="button" class="btn btn-primary" id="save">Guardar</button>
            </div>
            <hr>

            <div class="mt-5">
                <div class="d-flex mb-3">
                    <h3>Listado de circuitos</h3>
                    <button type="button" class="btn btn-sm "  data-bs-toggle="tooltip" data-bs-placement="top" title="Añadir circuito" id="add_circuito">
                        @include('icons.circle-plus', ['color' => '#00b341'])
                    </button>
                    <button type="button" class="btn btn-sm @if(empty($circuitos)) d-none @endif"  data-bs-toggle="tooltip" data-bs-placement="top" title="Añadir circuito" id="add_circuito_exitente">
                        @include('icons.circle-plus', ['color' => '#00abfb'])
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
                        <input type="hidden" id="id_competicion" value="{{$competicion->id}}">
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-success btn_add_circuito">Añadir circuito</button>
                    </div>
                </div>
                @include('competiciones.circuitos', ['circuitos' => $competicion->circuitos, 'competicion' => $competicion])
            </div>
        </form>
    </div>
</div>

@include('competiciones.modal_crear_circuito', ['competicion_id' => $competicion->id])

@endsection

@section('vite-script')
    @vite(['resources/js/competiciones.js'])
@endsection

