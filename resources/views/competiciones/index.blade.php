@extends('layouts.app')


@section('vite-css')
     @vite(['resources/sass/competiciones.scss'])
@endsection

@section('content')
<div class="bg-dark text-white card p-2">
    <div class="mt-2 d-flex justify-content-between">
        <h1>Competiciones</h1>
        <div class="">
            <a class="btn btn-primary ms-2" href="{{route('competiciones.create_view')}}">Crear</a>
        </div>
    </div>
    <div class="btn-option my-2">
        <a class="btn @if($_GET['tipo'] == 0) btn-warning @else btn-outline-warning @endif" href="{{route('competiciones.index', ['tipo' => 0])}}">Inscrito</a>
        <a class="btn @if($_GET['tipo'] == 1) btn-info @else btn-outline-info @endif" href="{{route('competiciones.index', ['tipo' => 1])}}">Propias</a>
        @if($user_admin->es_admin)
        <a class="btn @if($_GET['tipo'] == 2) btn-danger @else btn-outline-danger @endif" href="{{route('competiciones.index', ['tipo' => 2])}}">Todas</a>
        @endif
        <a class="btn @if($_GET['tipo'] == 3) btn-success @else btn-outline-success @endif" href="{{route('competiciones.index', ['tipo' => 3])}}">Públicas</a>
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
                <div class="col-lg-2 col-md-8 col-12">
                    <div class="form-group">
                        <label for="tags">Tags:</label>
                        <select id="tags" style="width: 100%;" name="tags[]" multiple data-dynamic="false">
                        </select>
                      </div>
                </div>
                <div class="col-lg-2 col-md-8 col-12">
                    <div class="form-group">
                        <label for="vehiculo">Vehiculo:</label>
                        <select id="vehiculo" style="width: 100%;" name="vehiculos_id[]" multiple data-dynamic="false">
                        </select>
                      </div>
                </div>
                <div class="col-lg-2 col-md-8 col-12">
                    <div class="form-group">
                        <label for="juego">Juego:</label>
                        <select id="juego" style="width: 100%;" name="juegos_id[]" multiple data-dynamic="false">
                        </select>
                      </div>
                </div>
                <div class="col-12 col-md-1 d-flex flex-column justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary btn-sm text-white" data-tipo="{{request('tipo')}}">Buscar</button>
                </div>
            </div>
        </form>
    </div>

    {{-- datatable --}}
    <div class="table-view">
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
                    <td>
                        <div>
                            {{ $competition->nombre }}
                        </div>
                        <div class="tags-list">
                            @foreach ($competition->tags as $tag)
                                <a href="{{route('competiciones.index', ['tipo' => $_GET['tipo'], 'tags' => [$tag->id]])}}">
                                    <span class="badge tag">{{$tag->name}}</span>
                                </a>
                            @endforeach
                            <span class="badge tag">{{@$competition->juego->nombre}}</span>
                            <span class="badge tag">{{@$competition->vehiculo->modelo}}</span>
                        </div>
                    </td>

                    <td class="text-center">{{ $competition->users()->count() .'/'. $competition->participantes }}</td>
                    <td>{{ $competition->user->name }}</td>
                    <td >
                        <div class="btn-acciones">
                            <a class="btn btn-primary" href="{{route('competiciones.show', ['id' => $competition->id])}}">
                                @include('icons.arrow-right', ['color' => '#ffffff'])
                            </a>
                        @if($user_admin->id == $competition->user_id || $user_admin->es_admin)
                            <a class="btn btn-warning" href="{{route('competiciones.edit', ['id' => $competition->id])}}">
                                @include('icons.edit-circle', ['color' => '#000000'])
                            </a>
                            <form action="{{route('competiciones.delete_competicion', ['id' => $competition->id])}}">
                                <button type="submit" class="btn btn-danger">
                                    @include('icons.equis', ['color' => '#ffffff' , 'width' => '24', 'height' => '24'])
                                </button>
                            </form>
                        @endif
                        </div>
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
</div>
@endsection

@section('vite-script')
@vite(['resources/js/competiciones.js'])
@endsection
