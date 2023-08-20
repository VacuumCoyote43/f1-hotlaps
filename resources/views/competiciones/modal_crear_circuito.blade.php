{{-- modal --}}
<div class="modal fade modal-lg" tabindex="-1" id="modal_circuito">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
        <div class="modal-header">
            <h5 class="modal-title">Añadir Circuito</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="form-circuito">
                @csrf
                <div class="row">
                    <input type="hidden" name="competicion_id" value="{{@$competicion_id}}">
                    <div class="col-lg-4 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="nombre">Nombre del circuito</label>
                            <input id="nombre" name="nombre" type="text"class=" form-control form-control-sm" placeholder="Nombre" >
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="pais">Pais</label>
                            <input id="pais" name="pais" type="text"class=" form-control form-control-sm" placeholder="Pais">
                        </div>
                    </div>
                    {{-- input para una imagen del campo mapa --}}
                    <div class="col-lg-4 col-md-8 col-12 mb-3">
                        <div class="form-group">
                            <label for="mapa">Mapa</label>
                            <input id="mapa" name="mapa" type="file" class="form-control form-control-sm" placeholder="mapa">
                        </div>
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn btn-success" id="save_circuito">Guardar</button>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
</div>
