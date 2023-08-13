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
                <div class="col-lg-3 col-6">
                    <div class="form-group">
                        <label for="nombre">Nombre de La competicion</label>
                        <input id="nombre" name="nombre" type="text"class=" form-control form-control-sm" placeholder="Nombre" value="{{@$competicion->nombre}}">
                    </div>
                </div>
                {{-- intentos en libres --}}
                <div class="col-3 col-md-2">
                    <div class="form-group">
                        <label for="intentos_libres">Intentos en libres</label>
                        <input id="intentos_libres" name="intentos_libres" type="text"class=" form-control form-control-sm" placeholder="Intentos en libres" value="{{@$competicion->intentos_libres}}">
                    </div>
                </div>
                {{-- Tandas --}}
                <div class="col-3 col-md-2">
                    <div class="form-group">
                        <label for="tandas">Número de tandas</label>
                        <input id="tandas" name="tandas" type="text"class=" form-control form-control-sm" placeholder="Tandas" value="{{@$competicion->tandas}}">
                    </div>
                </div>
                {{-- intentos en tandas --}}
                <div class="col-1">
                    <div class="form-group">
                        <label for="intentos">Intentos</label>
                        <input id="intentos" name="intentos" type="text"class=" form-control form-control-sm" placeholder="Intentos" value="{{@$competicion->intentos}}">
                    </div>
                </div>
                {{-- participantes --}}
                <div class="col-1">
                    <div class="form-group">
                        <label for="participantes">Participantes</label>
                        <input id="participantes" name="participantes" type="text"class=" form-control form-control-sm" placeholder="participantes" value="{{@$competicion->participantes}}">
                    </div>
                </div>
            </div>
            <div class="mt-5 ">
                <h3>Sistema de puntuación</h3>
                <div class="multicolumn-list" id="listado-puntos">
                    @include('competiciones.puntos', ['puntos' => json_decode($competicion->puntos) , 'participantes' => false])
                </div>
            </div>
            <div>
                <button type="button" class="btn btn-primary" id="save">Guardar</button>
            </div>
            <div class="mt-5">
                <h3>Listado de circuitos</h3>
                @include('competiciones.circuitos', ['circuitos' => $competicion->circuitos])
            </div>
        </form>
    </div>
</div>

@endsection

@section('vite-script')
    @vite(['resources/js/competiciones.js'])
@endsection

