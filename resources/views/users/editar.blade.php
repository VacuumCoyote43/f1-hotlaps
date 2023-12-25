@extends('layouts.app')

@section('content')
    <div class="card bg-dark text-white">
        <div class="card-body">
            <form class="form-user" novalidate="novalidate">
                @csrf
                <input type="hidden" name="id" value="{{@$user->id}}">
                <div class="col-12">
                    <h4 class="mb-1">
                        <span class="align-middle">Información del piloto</span>
                    </h4>
                </div>
                <div class="row mt-1 w-100">
                    <div class="col-12 col-lg-6 d-flex justify-content-center">
                        <div class="col-6 card bg-dark">
                            <img id="profile_prev" src="{{@$user->piloto->src}}" alt="">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="name">Nombre</label>
                                <input id="name" name="name" type="text"class=" form-control form-control-sm" placeholder="Nombre"value="{{@$user->name}}">
                            </div>
                        </div>

                        {{-- selector con las fotos de los pilotos --}}
                        <div class="col-12">
                            <label for="foto">Foto de piloto</label>
                            <select id="foto" class="form-select form-select-sm" aria-label=".form-select-sm example">
                                <option disabled selected>Selecciona una foto</option>
                                @if(isset($crear))
                                    @forelse ($pilotos as $piloto)
                                        <option data-id="{{$piloto->id}}"  value="{{$piloto->src}}" >{{$piloto->nombre}}</option>
                                    @empty
                                    @endforelse
                                @else
                                    @forelse ($pilotos as $piloto)
                                        <option data-id="{{$piloto->id}}"  value="{{$piloto->src}}" @if($piloto->id == $user->piloto->id) selected @endif>{{$piloto->nombre}}</option>
                                    @empty
                                    @endforelse
                                @endif
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="dorsal">Dorsal</label>
                                <input id="dorsal" name="dorsal" type="text"class=" form-control form-control-sm" placeholder="Dorsal"value="{{@$user->dorsal}}">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" name="email" type="text"class=" form-control form-control-sm" placeholder="email"value="{{@$user->email}}">
                            </div>
                        </div>
                        @isset($crear)
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="password">Contraseña</label>
                                    <input id="password" name="password" type="password" class=" form-control form-control-sm" placeholder="contraseña">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="password_repeat">Repetir contraseña</label>
                                    <input id="password_repeat" name="password_repeat" type="password" class=" form-control form-control-sm" placeholder="contraseña">
                                </div>
                            </div>
                        @endisset



                        <div class="col-12 mt-3 d-flex justify-content-around">
                            {{-- btn cambiar contraseña --}}
                            @if(!isset($crear))
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalchangepassword" id="changepasswordModal">
                                    Cambiar contraseña
                                </button>
                            @endif

                            {{-- btn guardar --}}
                            <button type="button" class="btn btn-primary btn-sm" id="save">
                                Guardar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

        {{-- modal cambiar contraseña --}}

        <div class="modal fade" id="modalchangepassword">
            <div class="modal-dialog">
              <div class="modal-content">
                <!--Header-->
                <div class="modal-header">
                  <h3 class="modal-title">Ingresa tu nueva contraseña</h3>
                  <button type="button" class="btn-close" data-dismiss="modal"></button>
                </div>
                <!--Body-->
                <div class="modal-body">
                  <form role="form">
                    <div class="form-group">
                      <input id="enterNewPassword" type="text" class="form-control mb-1" placeholder="Nueva contraseña">
                    </div>
                </form>
                </div>
                <!--Footer-->
                <div class="modal-footer">
                    <button class="btn btn-primary btn-block" id="changepassword">Cambiar contraseña</button>
                </div>
              </div>
            </div>
          </div>

@endsection

@section('vite-script')
    @vite('resources/js/users.js')
@endsection
