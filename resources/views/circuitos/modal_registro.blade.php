{{-- modal --}}
<div class="modal fade modal-lg" tabindex="-1" id="modal_registro">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
        <div class="modal-header">
            <h5 class="modal-title">Añadir nuevo tiempo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="form-registro">
                @csrf
                <div class="row">
                    <input type="hidden" name="competicion_id" value="{{$competicion_id}}" id="comp_id">
                    <input type="hidden" name="circuito_id" value="{{$circuito_id}}">
                    <input type="hidden" name="tanda" value="{{$tanda}}">
                    <input type="hidden" name="es_libre" value="{{$es_libre}}">

                    <div class="col-lg-3 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="user_id">Piloto</label>
                            <select name="user_id" id="user_id" class=" form-control form-control-sm">
                                @foreach ($users as $user)
                                    <option value="{{$user->id}}">{{$user->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="tiempo">Tiempo</label>
                            <input id="tiempo" name="tiempo" type="text" class=" form-control form-control-sm" placeholder="tiempo">
                        </div>
                    </div>
                    {{-- es_dnf --}}
                    <div class="col-lg-2 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="dnf">DNF</label>
                            <select name="dnf" id="dnf" class=" form-control form-control-sm">
                                <option value="0" selected>No</option>
                                <option value="1">Si</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="offtrack">Offtrack</label>
                            <select name="offtrack" id="offtrack" class=" form-control form-control-sm">
                                <option value="0" selected>No</option>
                                <option value="1">Si</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-success" id="save_registro" data-circuito="{{$circuito_id}}">Guardar</button>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
</div>
