<?php

namespace App\Http\Controllers;

use App\Models\Circuito;
use App\Models\CircuitoTanda;
use App\Models\Competicion;
use App\Models\Resultado;
use App\Models\Vuelta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class CircuitoController extends Controller
{
    //store
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'mapa' => 'required|file|mimes:jpeg,png,jpg,gif,avif|max:2048', // Ajusta las reglas de validación según tus necesidades
                'nombre' => 'required|unique:circuitos,nombre',
                'pais' => 'required',
            ]);

            $circuito = new Circuito();

            if ($request->file('mapa')->isValid()) {
                $originalName = $request->file('mapa')->getClientOriginalName();
                $path = $request->file('mapa')->storeAs('public/circuitos', $originalName); // Almacenar el archivo con el nombre original
                $circuito->mapa = $originalName;
            }
            $circuito->nombre = $request->nombre;
            $circuito->pais = $request->pais;
            $circuito->save();

            if(!is_null($request->competicion_id)){
                $competicion = Competicion::find($request->competicion_id);
                $competicion->circuitos()->attach($circuito->id);
            }


            DB::commit();
            return response()->json(['success' => 'Circuito creado correctamente'], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Error al crear el circuito'], 400);
        }

    }

    //sesion
    public function sesion(Request $request, $circuito_id, $competicion_id)
    {
        //de la relacion competiciones_has_circuitos coger el circuito con solo la competicion que le pasamos
        $circuito = Circuito::with(['competicion' => function($query) use ($competicion_id){
            $query->where('competicion_id', $competicion_id)
            ->with(['users' => function ($query) {
                    $query->with('piloto');
            }]);
        }])->with('vueltas')->find($circuito_id);


        $son_libres = CircuitoTanda::where('circuito_id', $circuito_id)->where('es_libre',1)->first();

        if(!is_null($son_libres) && $son_libres->tanda == $circuito->competicion[0]->intentos_libres){
            $son_libres = false;
        }else{
            $son_libres= 1;
        }

        $tanda_actual = CircuitoTanda::where('circuito_id', $circuito_id)->where('es_libre', 0)->orderBy('tanda', 'desc')->first();

        if(!is_null($tanda_actual) && $tanda_actual->tanda == $circuito->competicion[0]->tandas){
            $tanda_actual = false;
        }elseif(is_null($tanda_actual)){
            $tanda_actual['tanda']= 0;
        }

        $fastter_lap = Vuelta::where('circuito_id', $circuito_id)->with(['user' => function($query){ $query->with('piloto');}])
        ->where('es_libre', 0)
        ->where('dnf', 0)
        ->where('offtrack', 0)
        ->orderBy('tiempo', 'asc')->first();

        return view('circuitos.sesion', compact('circuito', 'son_libres', 'tanda_actual', 'fastter_lap'));
    }

    //save_registro

    public function save_registro(Request $request, $circuito_id, $competicion_id)
    {
        DB::beginTransaction();
        try {

            $request->validate([
                'user_id' => 'required',
                'competicion_id' => 'required',
                'tanda' => 'required',
                'es_libre' => 'required',
            ]);

            $competicion = Competicion::find($competicion_id);
            if(!$request->es_libre){
                if($competicion->tandas < $request->tanda){
                    DB::rollback();
                    return response()->json(['error' => 'No se puede guardar la vuelta, la tanda no existe'], 400);
                }

                $vueltas = Vuelta::where('user_id', $request->user_id)->where('competicion_id', $request->competicion_id)->where('circuito_id', $circuito_id)->where('tanda', $request->tanda)->where('es_libre', 0)->count();

                if($competicion->intentos <= $vueltas){
                    DB::rollback();
                    return response()->json(['error' => 'No se puede guardar la vuelta, limites de vueltas'], 400);
                }
            }else{
                $vueltas = Vuelta::where('user_id', $request->user_id)->where('competicion_id', $request->competicion_id)->where('circuito_id', $circuito_id)->where('es_libre', 1)->count();

                if($competicion->intentos_libres <= $vueltas){
                    DB::rollback();
                    return response()->json(['error' => 'No se puede guardar la vuelta, limites de vueltas'], 400);
                }
            }

            $vueltas = Vuelta::where('user_id', $request->user_id)->where('competicion_id', $request->competicion_id)->where('circuito_id', $circuito_id)->where('tanda', $request->tanda)->where('es_libre', $request->es_libre ? 1 : 0)->count();

            $vuelta = new Vuelta();
            $vuelta->tiempo = $request->dnf ? '99:99:998' : $request->tiempo;
            $vuelta->user_id = $request->user_id;
            $vuelta->competicion_id = $request->competicion_id;
            $vuelta->circuito_id = $circuito_id;
            $vuelta->tanda = $request->tanda;
            $vuelta->vuelta = $vueltas + 1;
            $vuelta->dnf = isset($request->dnf) ? 1 : 0;
            $vuelta->offtrack = isset($request->offtrack) ? 1 : 0;
            $vuelta->es_libre = $request->es_libre;
            $vuelta->save();

            DB::commit();
            return response()->json(['success' => 'Vuelta guardada correctamente', 'tanda' => $request->tanda, 'es_libre' => $request->es_libre], 200);

        } catch (\Exception $e) {
            DB::rollback();
            dd($e);
            return response()->json(['error' => 'Error al guardar la vuelta'], 500);
        }

    }

    public function get_leaderboard(Request $request, $circuito_id, $competicion_id, $tanda, $es_libre)
    {
        $vueltas = Vuelta::where('circuito_id', $circuito_id)
        ->where('competicion_id', $competicion_id)
        ->with(['user' => function ($query) {
            $query->with('piloto');
        }])
        ->where('tanda', $tanda)
        ->where('es_libre', $es_libre == 'true' ? 1 : 0)->orderBy('tiempo','asc')->get();

        $competicion = Competicion::with('users')->where('id',$competicion_id)->first();

        //map
        $resultados = [];
        foreach($competicion->users as $participante){
            $resultados[$participante->id]['laps'] = [];
            $resultados[$participante->id]['user'] = $participante;

                $resultados[$participante->id]['laps'] = $vueltas->map(function ($vuelta) use($tanda, $participante){
                    if($vuelta->tanda == $tanda && $participante->id == $vuelta->user_id){
                        return $vuelta;
                    }else{
                        return null;
                    }
                });
                $resultados[$participante->id]['laps'] = $resultados[$participante->id]['laps']->filter(function ($vuelta) {
                    return $vuelta != null;
                });
        }
        $fastter_lap = Vuelta::where('circuito_id', $circuito_id)->with(['user' => function($query){ $query->with('piloto');}])
        ->where('es_libre', 0)
        ->where('dnf', 0)
        ->where('offtrack', 0)
        ->orderBy('tiempo', 'asc')->first();

        $view = view('circuitos.listado_sesion', compact('resultados', 'fastter_lap'))->render();


        return response()->json(['html'=>$view, 'fastter_lap' => $fastter_lap]);
    }

    public function end_sesion(Request $request, $circuito_id, $competicion_id)
    {
        DB::beginTransaction();
        try{
            $competicion = Competicion::find($competicion_id);
            $participantes = $competicion->users;

            $this->generarVueltas($participantes, $competicion, $circuito_id, $request->tanda, is_null($request->es_libre) ? false : true);

            $circuito_tanda = new CircuitoTanda();
            $circuito_tanda->circuito_id = $circuito_id;
            $circuito_tanda->competicion_id = $competicion_id;
            $circuito_tanda->tanda = $request->tanda;
            $circuito_tanda->es_libre = $request->es_libre ? 1 : 0;
            $circuito_tanda->save();

            DB::commit();
            return response()->json(['success' => 'Tanda finalizada correctamente'], 200);
        }catch (\Exception $e) {
            DB::rollback();
            dd($e);
            return response()->json(['error' => 'Error al finalizar la tanda'], 500);
        }
    }

    public function save_sesion(Request $request, $circuito_id, $competicion_id)
    {

        $competicion = Competicion::find($competicion_id);
        $puntos = json_decode($competicion->puntos);
        $mejoresVueltas = Vuelta::select('users.id AS id', DB::raw('MIN(vueltas.tiempo) AS mejor_tiempo'))
        ->join('users', 'users.id', '=', 'vueltas.user_id')
        ->where('vueltas.circuito_id', $circuito_id)
        ->where('vueltas.dnf', 0)
        ->where('vueltas.es_libre', 0)
        ->where('vueltas.offtrack', 0)
        ->groupBy('users.id', 'vueltas.circuito_id')
        ->orderBy('mejor_tiempo', 'asc')
        ->get();

        foreach($mejoresVueltas as $key => $mejorVuelta){
            $resultado = new Resultado();
            $resultado->user_id = $mejorVuelta->id;
            $resultado->competicion_id = $competicion->id;
            $resultado->circuito_id = $circuito_id;
            $resultado->tiempo = $mejorVuelta->mejor_tiempo;
            $index = ($key+1);
            $resultado->puntos = $puntos->$index;

            $resultado->save();
        }

        return response()->json(['success' => 'Sesión guardada correctamente', 'competicion_id' => $competicion->id], 200);
    }

    public function generarVueltas($participantes, $competicion, $circuito_id, $tanda, $es_libre)
    {
        foreach($participantes as $participante){
            $vueltas = Vuelta::where('circuito_id', $circuito_id)->where('tanda',$tanda)->where('user_id', $participante->id)->where('es_libre', $es_libre)->count();
            if($es_libre){
                if($vueltas < $competicion->intentos_libres){
                    $dif = $competicion->intentos_libres - $vueltas;
                }else{
                    $dif = 0;
                }
            }else{
                if($vueltas < $competicion->intentos){
                    $dif = $competicion->intentos - $vueltas;
                }else{
                    $dif = 0;
                }
            }

            for($i = 1; $i <= $dif; $i++){
                $vuelta = new Vuelta();
                $vuelta->user_id = $participante->id;
                $vuelta->circuito_id = $circuito_id;
                $vuelta->competicion_id = $competicion->id;
                $vuelta->tanda = $tanda;
                $vuelta->es_libre = $es_libre ? 1 : 0;
                $vuelta->tiempo = '99:99:999';
                $vuelta->dnf = 0;
                $vuelta->offtrack = 0;
                $vuelta->vuelta = $vueltas + $i;
                $vuelta->save();
            }

        }
    }

    //index
    public function index()
    {
        $circuitos = Circuito::paginate(10);
        return view('circuitos.index', compact('circuitos'));
    }
}
