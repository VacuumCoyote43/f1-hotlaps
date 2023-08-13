@extends('layouts.app')

@section('vite-css')
    @vite('resources/sass/preview-competicion.scss')
@endsection

@section('content')
    <div class="container bg-dark text-white card">
        @if(count($mis_competiciones)>0)
            <div class="mis-competiciones mt-3">
                <h1>Mis competiciones</h1>
                @foreach ($mis_competiciones as $competicion)
                    @include('competiciones.preview', ['competicion' => $competicion , 'propietario' => true])
                @endforeach
            </div>
        @endif
        @if(count($competiciones_participacion)>0)
            <div class="competiciones-participacion mt-5">
                <h1>Competiciones en las que participo</h1>
                @foreach ($competiciones_participacion as $competicion)
                    @include('competiciones.preview', ['competicion' => $competicion, 'propietario' => false])
                @endforeach
            </div>
        @endif
    </div>
    @include('layouts.modal_participantes')
@endsection

@section('vite-script')
    @vite(['resources/js/home.js'])
@endsection
