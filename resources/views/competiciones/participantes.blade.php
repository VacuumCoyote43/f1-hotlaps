<div class="leaderboard">
    <table class="table-container" style="width: 95%!important; margin:1rem;">
        @foreach ($users as $user)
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
            </tr>
        @endforeach
    </table>
</div>
