@extends('layouts.app')

@section('vite-css')
    @vite('resources/sass/competiciones.scss')
    @vite('resources/sass/podio.scss')
    @vite('resources/sass/circuit.scss')

@endsection

@section('content')
<div class="card bg-dark text-white">
    <div class="card-body">
        <div class="d-flex justify-content-center">
            <h1>{{$competicion->nombre}}</h1>
        </div>
        <div class="">
            <h3 class="titulo">Clasificación</h3>
            @include('competiciones.podio', ['resultados' => $resultados])
        </div>
        <div class="mt-5">
            <h3 class="titulo">Listado de circuitos</h3>
            @include('competiciones.circuitos', ['circuitos' => $competicion->circuitos])
        </div>
        @if(!empty($mensaje))
            <input type="hidden" id="mssg" value="{{$mensaje}}">
            <input type="hidden" id="comp_id" value="{{$competicion->id}}">
        @endif
    </div>
</div>
@include('competiciones.modal_result')
@endsection

@section('vite-script')
    @vite(['resources/js/competiciones_show.js'])
@endsection
