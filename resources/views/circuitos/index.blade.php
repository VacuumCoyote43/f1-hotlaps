@extends('layouts.app')

@section('content')
<div class="bg-dark text-white card p-2">
    <div class="mt-2">
        <h1>circuitos</h1>
    </div>

    <div class="btn-option my-2 d-flex">
        <a class="btn btn-primary ms-2 modal-crear-circuito">Crear</a>
    </div>

    <div class="d-flex justify-content-between">
        <div id="heading-search" class="btn text-white mx-3 mt-1 px-3">
            Busqueda avanzada
        </div>
    </div>
    <div id="collapse-content" class="collapse-content" style="display:none;">
        <form action="{{route('circuitos.index')}}">
            <div class="row">
                <div class="form-group col-12 col-md-3">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control form-control-sm" id="nombre" name="nombre">
                </div>
                <div class="form-group col-12 col-md-3">
                    <label for="pais">Pais</label>
                    <input type="text" class="form-control form-control-sm" id="pais" name="pais">
                </div>
                <div class="col-12 col-md-1 d-flex flex-column justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary btn-sm text-white" >Buscar</button>
                </div>
            </div>
        </form>
    </div>

    {{-- datatable --}}
    <table id="table" class="table table-striped table-bordered table-dark mt-3">
        <thead>
            <tr>
                <th>Circuito</th>
                <th>Pais</th>
                <th>Mapa</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($circuitos as $circuito)
            <tr >
                <td>{{$circuito->nombre}}</td>
                <td>{{$circuito->pais}}</td>
                <td class="d-flex justify-content-center">
                    <a class="btn btn-primary ver-circuito" data-circuito="/storage/circuitos/{{$circuito->mapa}}">
                        @include('icons.road', ['color' => '#ffffff', 'width' => '24', 'height' => '24'])
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center paginador">
        @if($isMobile)
            {{ $circuitos->links('pagination::simple-bootstrap-5') }}
        @else
            {{ $circuitos->links() }}
        @endif
    </div>
</div>
@include('circuitos.modal_circuito')
@include('competiciones.modal_crear_circuito')
@endsection

@section('vite-script')
    @vite('resources/js/circuitos.js')
@endsection


