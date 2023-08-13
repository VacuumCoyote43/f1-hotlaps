<div class="leaderboard">
    <table class="table-container">
        @foreach ($resultados as $resultado)
            @php
                $podio_pos = $loop->index+1;
                $podio_class = '';

                if ($podio_pos == 1) {
                    $podio_class = 'first';
                } elseif ($podio_pos == 2) {
                    $podio_class = 'second';
                } elseif ($podio_pos == 3) {
                    $podio_class = 'third';
                }
            @endphp
        <tr class="table-content driver mb-2">
            <td class="align-items-center ml">
            <span class="position {{$resultado->team}}">{{$loop->index+1}}</span>
            <div class="ms-3 driver-info">
                <img class="img-fluid" src="{{$resultado->src}}" alt="">
                <div class="driver-info-text">
                    <span class="driver-name"></span>
                    <span class="driver-surname">{{$resultado->name}}</span>
                    <span class="team">{{str_replace('_',' ',$resultado->team)}}</span>
                </div>
            </div>
            </td>
            <td class="d-flex text-center align-items-center">
            <span class="points {{$podio_class}}">{{$resultado->puntos}} PTS</span>
            </td>
        </tr>
        @endforeach
    </table>
</div>
