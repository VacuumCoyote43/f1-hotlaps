@extends('layouts.app')


@section('vite-css')
@endsection

@section('content')
<div class="bg-dark text-white card p-2">
    <div class="mt-2">
        <h1>Usuarios</h1>
    </div>
    <div class="btn-option my-2 d-flex justify-content-between">
        <div>
            <a class="btn btn-primary ms-2" href="{{route('users.create')}}">Crear</a>
        </div>
    </div>
    <div class="d-flex justify-content-between">
        <div id="heading-search" class="btn text-white mx-3 mt-1 px-3">
            Busqueda avanzada
        </div>
    </div>
    <div id="collapse-content" class="collapse-content" style="display:none;">
        <form action="{{route('users.listado')}}">
            <div class="row">
                <div class="form-group col-12 col-md-3">
                    <label for="name">Nombre</label>
                    <input type="text" class="form-control form-control-sm" id="name" name="name">
                </div>
                <div class="form-group col-12 col-md-3">
                    <label for="dorsal">Dorsal</label>
                    <input type="text" class="form-control form-control-sm" id="dorsal" name="dorsal">
                </div>
                <div class="form-group col-12 col-md-3">
                    <label for="email">Email</label>
                    <input type="text" class="form-control form-control-sm" id="email" name="email">
                </div>
                <div class="col-12 col-md-1 d-flex flex-column justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary btn-sm text-white">Buscar</button>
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
                    <th>Dorsal</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr >
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->dorsal }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="btn-acciones">
                        <a class="btn btn-warning" href="{{route('users.edit', ['id' => $user->id])}}">
                            @include('icons.edit-circle', ['color' => '#000000'])
                        </a>
                        <button type="submit" class="btn btn-danger">
                            @include('icons.equis', ['color' => '#ffffff' , 'width' => '24', 'height' => '24'])
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center paginador">
            @if($isMobile)
                {{ $users->links('pagination::simple-bootstrap-5') }}
            @else
                {{ $users->links() }}
            @endif
        </div>
    </div>
</div>
@endsection

@section('vite-script')
    @vite(['resources/js/users.js'])
@endsection
