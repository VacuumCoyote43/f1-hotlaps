<ul>
    @foreach ($users as $user)
        <li>
            <p>{{$user->dorsal}} - {{$user->name}}</p>
        </li>
    @endforeach
</ul>
