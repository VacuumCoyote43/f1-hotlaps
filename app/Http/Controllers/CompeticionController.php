<?php

namespace App\Http\Controllers;

use App\Models\Circuito;
use App\Models\Competicion;
use App\Models\Juego;
use App\Models\Resultado;
use App\Models\Tag;
use App\Models\User;
use App\Models\Vehiculo;
use App\Models\Vuelta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use function PHPSTORM_META\map;

class CompeticionController extends Controller
{

    //index
    public function index(Request $request)
    {
        // coger los datos nombre y user.name para meterlos en la consulta


        $competiciones = Competicion::with('users');

        if(!empty($request->input('nombre'))){
            $nombre = $request->input('nombre');
            $competiciones = $competiciones->where('nombre', 'like', '%'.$nombre.'%');
        }

        if(!empty($request->input('user.name'))){
            $user_name = $request->input('user.name');
            $competiciones = $competiciones->whereHas('users', function ($query) use ($user_name) {
                $query->where('name', 'like', '%'.$user_name.'%');
            });
        }

        if(!empty($request->input('vehiculos_id'))){
            $vehiculos_id = $request->input('vehiculos_id');
            $competiciones = $competiciones->whereIn('vehiculo_id', $vehiculos_id);
        }

        if(!empty($request->input('juegos_id'))){
            $juego_id = $request->input('juegos_id');
            $competiciones = $competiciones->whereIn('juego_id', $juego_id);
        }

        if(!empty($request->input('tags'))){
            $tags = $request->input('tags');
            $competiciones = $competiciones->whereHas('tags', function ($query) use ($tags) {
                $query->whereIn('tag_id', $tags);
            });
        }


        if($request->tipo == 1){
            $user = auth()->user();
            $competiciones = $competiciones->where('user_id', $user->id)->paginate(10)->appends(['tipo' => 1]);
        }else if($request->tipo == 0){
            $user = auth()->user();
            $competiciones = $competiciones->whereHas('users', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->paginate(10)->appends(['tipo' => 0]);
        }else if($request->tipo == 3){
            $competiciones = $competiciones->where('publica', 1)->paginate(10)->appends(['tipo' => 3]);
        }else{
            $competiciones = $competiciones->paginate(10)->appends(['tipo' => 2]);
        }

        return view('competiciones.index', compact('competiciones'));
    }

    //create_view
    public function create_view()
    {
        $create = true;
        return view('competiciones.edit', compact('create'));
    }

    //edit
    public function edit(Request $request, $competicion_id)
    {

        //get the competicion with the circuitos and scopeBestTime and user
        $competicion = Competicion::with(['circuitos' => function ($query) use ($competicion_id) {
            $query->with(['resultados' => function ($query) use ($competicion_id) {
                $query->where('competicion_id', $competicion_id)->orderBy('tiempo', 'asc')
                    ->join('users', 'users.id', '=', 'resultados.user_id')
                    ->select('users.name', 'users.dorsal', 'pilotos.src', 'resultados.*')
                    ->leftjoin('pilotos', 'pilotos.id', '=', 'users.piloto_id');
            }]);
        }])->with(['users' => function($query){
            $query->with('piloto')
            ->with('resultados_competicion');
        }])->with('vehiculo')
        ->with('tags')
        ->find($competicion_id);

        //obtener los circuitos que no estan en la competicion
        $circuitos = Circuito::whereDoesntHave('competicion', function ($query) use ($competicion_id) {
            $query->where('competicion_id', $competicion_id);
        })->get();

        $pilotos = User::whereDoesntHave('participaciones', function ($query) use ($competicion_id) {
            $query->where('competicion_id', $competicion_id);
        })->where('id','<>',1)->get();

        if($request->mensaje){
            $mensaje = $request->mensaje;
        }else{
            $mensaje = '';
        }

        return view('competiciones.edit', compact('competicion', 'circuitos', 'pilotos', 'mensaje'));
    }

    //update
    public function update(Request $request)
    {



        //revisar si el campo tags existe o hay que crearlo
        $tags = $this->check_tags($request->input('tags'));

        $competicion_id = $request->input('id');
        $competicion = Competicion::find($competicion_id);

        //revisar si el campo vehiculo_id existe o hay que crearlo
        if(str_contains($request->input('vehiculo_id'), 'new:')){
            $vehiculo_id = str_replace('new:', '', $request->input('vehiculo'));
            $vehiculo = Vehiculo::where('modelo', $vehiculo_id)->first();

            if(!$vehiculo){
                $vehiculo = Vehiculo::create([
                    'modelo' => $vehiculo_id,
                ]);
            }

            $competicion->vehiculo_id = $vehiculo->id;
        }else{
            $competicion->vehiculo_id = $request->input('vehiculo_id');
        }

        //revisar si el campo juego_id existe o hay que crearlo
        if(str_contains($request->input('juego_id'), 'new:')){
            $juego_id = str_replace('new:', '', $request->input('juego'));
            $juego = Juego::where('nombre', $juego_id)->first();

            if(!$juego){
                $juego = Juego::create([
                    'nombre' => $juego_id,
                    'slug' => Str::str_slug($juego_id),
                ]);
            }

            $competicion->juego_id = $juego->id;
        }else{
            $competicion->juego_id = $request->input('juego_id');
        }

        //sync tags
        $competicion->tags()->sync($tags);
        //montar un json con los puntos
        $puntos = [];
        for($i=1; $i<=$request->input('participantes'); $i++){
            $puntos[$i] =$request->input('participante-'.$i);
        }
        $competicion->puntos = json_encode($puntos);
        $competicion->publica = $request->input('publica') == 'publica' ? 1 : 0;
        $request->request->remove('publica');

        $competicion->update($request->all());
        return response()->json(['success' => 'Competicion actualizada correctamente']);
    }

    //check_tags
    public function check_tags($tags)
    {
        $tags = array_map(function ($tag) {
            if(str_contains($tag, 'new:')){
                $tag = str_replace('new:', '', $tag);
                if(!Tag::where('name', $tag)->first()){
                    $tag = Tag::create([
                        'name' => $tag,
                        'slug' => Str::slug($tag),
                    ]);
                }else{
                    $tag = Tag::where('name', $tag)->first();
                }

                $tag_id = $tag->id;
            }else{
                $tag_id = $tag;
            }
            return $tag_id;
        }, $tags);

        return $tags;
    }

    //show
    public function show(Request $request, $competicion_id)
    {
        $mensaje = '';

        if($request->input('invitacion')){
            $user = auth()->user();
            $mensaje = 'Te has unido a la competicion correctamente';
            //si el usuario esta en la competicion no se puede unir
            $comp = Competicion::find($competicion_id)->whereHas('users', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->first();

            //revisar el cupo de la competicion
            $competicion = Competicion::find($competicion_id);

            if($competicion->participantes == $competicion->users->count()){
                $mensaje = 'La competicion ya tiene el numero maximo de participantes';
                if($competicion->publica == 0){
                    return redirect()->route('competiciones.index', ['tipo' => 3, 'mensaje' => $mensaje]);
                }
            }else{
                if($comp){
                    $mensaje = 'Ya estas en la competicion';
                }else{
                    $comp = Competicion::find($competicion_id);
                    $comp->users()->attach($user->id);
                }
            }


        }

        $competicion = Competicion::with(['circuitos' => function ($query) use ($competicion_id) {
            $query->with(['resultados' => function ($query) use ($competicion_id) {
                $query->where('competicion_id', $competicion_id)->orderBy('tiempo', 'asc')
                    ->join('users', 'users.id', '=', 'resultados.user_id')
                    ->select('users.name', 'users.dorsal', 'pilotos.src', 'resultados.*')
                    ->leftjoin('pilotos', 'pilotos.id', '=', 'users.piloto_id');
            }])->orderBy('circuitos.id', 'desc');
        }])->with('users')->find($competicion_id);

        $resultados = DB::table('resultados_competicion')
        ->join('users', 'users.id', '=', 'user_id')
        ->join('pilotos', 'pilotos.id', '=', 'users.piloto_id')
        ->select('users.name', 'users.dorsal', 'pilotos.src', 'pilotos.team', 'resultados_competicion.*')
        ->where('competicion_id', $competicion_id)->get();

        return view('competiciones.show', compact('competicion', 'resultados', 'mensaje'));
    }

    //participantes
    public function participantes($competicion_id)
    {
        $users =  User::whereHas('participaciones', function ($query) use ($competicion_id) {
            $query->where('competicion_id', $competicion_id);
        })->get();

        $view = view('competiciones.participantes', compact('users'))->render();
        return response()->json(['html'=>$view]);
    }

    public function ver_resultados($circuito_id, $competicion_id)
    {
        //obtener las vueltas libres de los pilotos que esten en la competicion
        $vueltas_libres = Vuelta::where('circuito_id', $circuito_id)
        ->join('competiciones_has_users', 'competiciones_has_users.user_id', '=', 'vueltas.user_id')
        ->where('vueltas.competicion_id', $competicion_id)
        ->with(['user' => function ($query) {
            $query->with('piloto');
        }])
        ->where('es_libre', 1)->orderBy('tiempo','asc')->get();

        $vueltas = Vuelta::where('circuito_id', $circuito_id)
        ->where('competicion_id', $competicion_id)
        ->with(['user' => function ($query) {
            $query->with('piloto');
        }])
        ->where('es_libre', 0)->orderBy('tiempo','asc')->get();

        $competicion = Competicion::with('users')->where('id',$competicion_id)->first();

        //map
        $resultados = [];
        foreach($competicion->users as $participante){
            $resultados[$participante->id]['laps'] = [];
            $resultados[$participante->id]['user'] = $participante;

            for($i=1; $i<=$competicion->tandas; $i++){

                $resultados[$participante->id]['laps'][$i] = $vueltas->map(function ($vuelta) use($i, $participante){
                    if($vuelta->tanda == $i && $participante->id == $vuelta->user_id){
                        return $vuelta;
                    }else{
                        return null;
                    }
                });
                $resultados[$participante->id]['laps'][$i] = $resultados[$participante->id]['laps'][$i]->filter(function ($vuelta) {
                    return $vuelta != null;
                });
            }
        }


        $view = view('competiciones.resultados', compact('resultados', 'vueltas_libres', 'competicion'))->render();

        return $view;
    }


    //add_circuito
    public function add_circuito(Request $request)
    {
        $competicion_id = $request->input('competicion');
        $circuito_id = $request->input('circuito');

        $competicion = Competicion::find($competicion_id);

        $competicion->circuitos()->attach($circuito_id);

        return response()->json(['success' => 'Circuito añadido correctamente']);
    }

    //add_piloto
    public function add_piloto(Request $request)
    {
        $competicion_id = $request->input('competicion');
        $user_id = $request->input('piloto');

        $competicion = Competicion::find($competicion_id);
        if($competicion->participantes == $competicion->users->count()){
            return response()->json(['error' => 'La competicion ya tiene el numero maximo de participantes'], 400);
        }

        $competicion->users()->attach($user_id);

        return response()->json(['success' => 'Piloto añadido correctamente'], 200);
    }

    //store
    public function create(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'nombre' => 'required|unique:competiciones',
                'tandas' => 'required',
                'intentos' => 'required',
                'intentos_libres' => 'required',
                'participantes' => 'required',
            ]);

            $puntos = [];
            for($i=1; $i<=$request->input('participantes'); $i++){
                $puntos[$i] =$request->input('participante-'.$i);
            }

            $request->merge([
                'user_id' => auth()->user()->id,
                'puntos' => json_encode($puntos),
                'publica' => $request->input('publica') == 'publica' ? 1 : 0,
            ]);


            //revisar si el campo vehiculo_id existe o hay que crearlo
            if(str_contains($request->input('vehiculo_id'), 'new:')){
                $vehiculo_id = str_replace('new:', '', $request->input('vehiculo'));
                $vehiculo = Vehiculo::where('modelo', $vehiculo_id)->first();

                if(!$vehiculo){
                    $vehiculo = Vehiculo::create([
                        'modelo' => $vehiculo_id,
                    ]);
                }

                $request->merge([
                    'vehiculo_id' => $vehiculo->id,
                ]);
            }

            //revisar si el campo juego_id existe o hay que crearlo
            if(str_contains($request->input('juego_id'), 'new:')){
                $juego_id = str_replace('new:', '', $request->input('juego'));
                $juego = Juego::where('nombre', $juego_id)->first();

                if(!$juego){
                    $juego = Juego::create([
                        'nombre' => $juego_id,
                        'slug' => Str::str_slug($juego_id),
                    ]);
                }

                $request->merge([
                    'juego_id' => $juego->id,
                ]);
            }

            $tags = $this->check_tags($request->input('tags'));

            $competicion = Competicion::create($request->all());
            //sync tags
            $competicion->tags()->sync($tags);
            DB::commit();
            return response()->json(['mensaje' => 'Competicion creada correctamente', 'competicion_id' => $competicion->id], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), 500);
        }
    }

    //delete_user
    public function delete_user($competicion_id, $user_id)
    {
        DB::beginTransaction();
        try{
            $competicion = Competicion::find($competicion_id);
            $competicion->users()->detach($user_id);
            DB::commit();
            return response()->json(['mensaje' => 'Usuario eliminado correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), 500);
        }

    }

    //delete_competicion
    public function delete_competicion($competicion_id)
    {
        DB::beginTransaction();
        try{
            $competicion = Competicion::find($competicion_id);
            //eliminar las vueltas de los circuitos de la competicion
            $competicion->circuitos()->detach();
            //eliminar los usuarios de la competicion
            $competicion->users()->detach();
            //eliminar los tags de la competicion
            $competicion->tags()->detach();
            //los registros de la tabla vueltas que esten en la competicion
            $vueltas = Vuelta::where('competicion_id', $competicion_id)->delete();
            $resultados = Resultado::where('competicion_id', $competicion_id)->delete();
            $competicion->delete();
            DB::commit();
            return response()->json(['mensaje' => 'Competicion eliminada correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), 500);
        }

    }
}
