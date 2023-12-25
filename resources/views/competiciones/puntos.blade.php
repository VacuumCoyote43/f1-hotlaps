@if (!$participantes)
    @foreach ($puntos as $puesto)
        <div class="col-lg-2 col-md-3 col-sm-4 col-12 d-flex p-1 participante list-item p-2">
            <label for="participante-{{$loop->index+1}}">{{($loop->index +1) < 10 ? '0'.$loop->index +1 : $loop->index +1}} º</label>
            <input id="participante-{{$loop->index+1}}" name="participante-{{$loop->index+1}}" type="text"class=" form-control form-control-sm ms-4 participante-input" placeholder="PT" value="{{$puesto}}">
        </div>
    @endforeach
@endif
