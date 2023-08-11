@if (!$participantes)
    @foreach ($puntos as $puesto)
        <div class="d-flex p-1 participante list-item p-2">
            <label for="participante-{{$puesto}}">{{($loop->index +1) < 10 ? '0'.$loop->index +1 : $loop->index +1}} º</label>
            <input id="participante-{{$puesto}}" name="participante-{{$puesto}}" type="text"class=" form-control form-control-sm ms-4" placeholder="PT" value="{{$puesto}}">
        </div>
    @endforeach
@else
    @for ($i = 1; $i <= $participantes; $i++)
        <div class="d-flex p-1 participante list-item p-2">
            <label for="participante-{{$i}}">{{($i +1) < 10 ? '0'.$i +1 : $i +1}}º</label>
            <input id="participante-{{$i}}" name="participante-{{$i}}" type="text"class=" form-control form-control-sm ms-4" placeholder="PT" value=" ">
        </div>
    @endfor
@endif
