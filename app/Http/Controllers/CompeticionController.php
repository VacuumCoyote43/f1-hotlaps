<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\User;
use App\Models\Vuelta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        }else{
            $nombre = '';
        }

        if(!empty($request->input('user.name'))){
            $user_name = $request->input('user.name');
            $competiciones = $competiciones->whereHas('users', function ($query) use ($user_name) {
                $query->where('name', 'like', '%'.$user_name.'%');
            });
        }else{
            $user_name = '';
        }


        if($request->tipo == 1){
            $user = auth()->user();
            $competiciones = $competiciones->where('user_id', $user->id)->paginate(10)->appends(['tipo' => 1]);
        }else if($request->tipo == 0){
            $user = auth()->user();
            $competiciones = $competiciones->whereHas('users', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->paginate(10)->appends(['tipo' => 0]);
        }else{
            $competiciones = $competiciones->paginate(10)->appends(['tipo' => 2]);
        }
        return view('competiciones.index', compact('competiciones'));
    }

    //edit
    public function edit( $competicion_id)
    {
        //get the competicion with the circuitos and scopeBestTime and user
        $competicion = Competicion::with(['circuitos' => function ($query) use ($competicion_id) {
            $query->with(['resultados' => function ($query) use ($competicion_id) {
                $query->where('competicion_id', $competicion_id)->orderBy('tiempo', 'asc')
                    ->join('users', 'users.id', '=', 'resultados.user_id')
                    ->select('users.name', 'users.dorsal', 'pilotos.src', 'resultados.*')
                    ->leftjoin('pilotos', 'pilotos.id', '=', 'users.piloto_id');
            }]);
        }])->find($competicion_id);

        return view('competiciones.edit', compact('competicion'));
    }

    //update
    public function update(Request $request)
    {
        $competicion_id = $request->input('id');
        $competicion = Competicion::find($competicion_id);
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

    //show
    public function show( $competicion_id)
    {
        $competicion = Competicion::with(['circuitos' => function ($query) use ($competicion_id) {
            $query->with(['resultados' => function ($query) use ($competicion_id) {
                $query->where('competicion_id', $competicion_id)->orderBy('tiempo', 'asc')
                    ->join('users', 'users.id', '=', 'resultados.user_id')
                    ->select('users.name', 'users.dorsal', 'pilotos.src', 'resultados.*')
                    ->leftjoin('pilotos', 'pilotos.id', '=', 'users.piloto_id');
            }])->orderBy('circuitos.id', 'desc');
        }])->find($competicion_id);

        $resultados = DB::table('resultados_competicion')
        ->join('users', 'users.id', '=', 'user_id')
        ->join('pilotos', 'pilotos.id', '=', 'users.piloto_id')
        ->select('users.name', 'users.dorsal', 'pilotos.src', 'pilotos.team', 'resultados_competicion.*')
        ->where('competicion_id', $competicion_id)->get();



        return view('competiciones.show', compact('competicion', 'resultados'));
    }

    //participantes
    public function participantes($competicion_id)
    {
        $users =  User::whereHas('competiciones', function ($query) use ($competicion_id) {
            $query->where('competicion_id', $competicion_id);
        })->get();

        $view = view('competiciones.participantes', compact('users'))->render();
        return response()->json(['html'=>$view]);
    }

    public function ver_resultados($circuito_id, $competicion_id)
    {
        $vueltas_libres = Vuelta::where('circuito_id', $circuito_id)->where('competicion_id', $competicion_id)->where('es_libre', 1)->orderBy('tiempo','asc')->get();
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

}
