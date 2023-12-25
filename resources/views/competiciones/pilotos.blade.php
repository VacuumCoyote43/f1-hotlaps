<div class="leaderboard">
    <table class="table-container">
        @foreach ($pilotos as $user)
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
                    <span class="position {{$user->piloto->team}}">{{$user->dorsal}}</span>
                    <div class="ms-3 driver-info">
                        <img class="img-fluid" src="{{$user->piloto->src}}" alt="">
                        <div class="driver-info-text">
                            <span class="driver-name"></span>
                            <span class="driver-surname">{{$user->name}}</span>
                            <span class="team">{{str_replace('_',' ',$user->piloto->team)}}</span>

                        </div>
                    </div>
                </td>
                <td class="d-flex text-center align-items-center">
                    <a data-user="{{$user->id}}" data-competicion="{{$competicion->id}}" class="btn btn-delete-piloto">
                        @include('icons.equis', ['color' => '#dc3545', 'width' => 24 , 'height' => 24])
                    </a>
                </td>
            </tr>
        @endforeach
    </table>
</div>
