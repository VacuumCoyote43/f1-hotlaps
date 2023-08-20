@extends('layouts.app')


@section('vite-css')
     @vite(['resources/sass/competiciones.scss'])
@endsection

@section('content')
<div class="bg-dark text-white card p-2">
    <div class="mt-2">
        <h1>Competiciones</h1>
    </div>

    <div class="btn-option my-2 d-flex justify-content-between">
        <div>
            <a class="btn btn-warning" href="{{route('competiciones.index', ['tipo' => 0])}}">Inscrito</a>
            <a class="btn btn-success ms-2" href="{{route('competiciones.index', ['tipo' => 1])}}">Propias</a>
            <a class="btn btn-success ms-2" href="{{route('competiciones.index', ['tipo' => 3])}}">Públicas</a>
            @if($user_admin->es_admin)
            <a class="btn btn-danger ms-2" href="{{route('competiciones.index', ['tipo' => 2])}}">Todas</a>
            @endif

        </div>
        <a class="btn btn-primary ms-2" href="{{route('competiciones.create')}}">Crear</a>
    </div>

    <div class="d-flex justify-content-between">
        <div id="heading-search" class="btn text-white mx-3 mt-1 px-3">
            Busqueda avanzada
        </div>
    </div>
    <div id="collapse-content" class="collapse-content" style="display:none;">
        <form action="{{route('competiciones.index')}}">
            <input type="hidden" name="tipo" value="{{ request('tipo')}}">
            <div class="row">
                <div class="form-group col-12 col-md-3">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control form-control-sm" id="nombre" name="nombre">
                </div>
                <div class="form-group col-12 col-md-3">
                    <label for="user.name">Propietario</label>
                    <input type="text" class="form-control form-control-sm" id="user.name" name="user.name">
                </div>
                <div class="col-1 d-flex flex-column justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm text-white" data-tipo="{{request('tipo')}}">Buscar</button>
                </div>
            </div>
        </form>
    </div>

    {{-- datatable --}}
    <table id="table" class="table table-striped table-bordered table-dark mt-3">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Participantes</th>
                <th>Creador</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($competiciones as $competition)
            <tr >
                <td>{{ $competition->nombre }}</td>
                <td class="text-center">{{ $competition->users()->count() .'/'. $competition->participantes }}</td>
                <td>{{ $competition->user->name }}</td>
                <td class="btn-acciones">
                    <a class="btn btn-primary" href="{{route('competiciones.show', ['id' => $competition->id])}}">
                        @include('icons.arrow-right', ['color' => '#ffffff'])
                    </a>
                    @if($user_admin->id == $competition->user_id)
                        <a class="btn btn-warning" href="{{route('competiciones.edit', ['id' => $competition->id])}}">
                            @include('icons.edit-circle', ['color' => '#000000'])
                        </a>
                        <button type="submit" class="btn btn-danger">
                            @include('icons.equis', ['color' => '#ffffff' , 'width' => '24', 'height' => '24'])
                        </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center paginador">
        @if($isMobile)
            {{ $competiciones->links('pagination::simple-bootstrap-5') }}
        @else
            {{ $competiciones->links() }}
        @endif
    </div>
</div>
@endsection

@section('vite-script')
@vite(['resources/js/competiciones.js'])
@endsection
