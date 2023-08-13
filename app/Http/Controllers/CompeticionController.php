<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompeticionController extends Controller
{

    //index
    public function index()
    {
        $competiciones = Competicion::all();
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
        dd(bcrypt('fabio'));
        $competicion = Competicion::with(['circuitos' => function ($query) use ($competicion_id) {
            $query->with(['resultados' => function ($query) use ($competicion_id) {
                $query->where('competicion_id', $competicion_id)->orderBy('tiempo', 'asc')
                    ->join('users', 'users.id', '=', 'resultados.user_id')
                    ->select('users.name', 'users.dorsal', 'pilotos.src', 'resultados.*')
                    ->leftjoin('pilotos', 'pilotos.id', '=', 'users.piloto_id');
            }])->orderBy('circuitos.id', 'desc');
        }])->find($competicion_id);




        $resultados = DB::table('resultados_competicion')
        ->join('users', 'users.id', '=', 'resultados.user_id')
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

}
