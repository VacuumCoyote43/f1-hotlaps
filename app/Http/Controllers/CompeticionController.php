<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use App\Models\User;
use Illuminate\Http\Request;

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
        $competicion = Competicion::with('circuitos')->find($competicion_id);
        return view('competiciones.edit', compact('competicion'));
    }

    //show
    public function show( $competicion_id)
    {
        $competicion = Competicion::find($competicion_id);
        return view('competiciones.show', compact('competicion'));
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
