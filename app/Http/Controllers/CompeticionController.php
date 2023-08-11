<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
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
        $competicion = Competicion::find($competicion_id);
        return view('competiciones.edit', compact('competicion'));
    }

}
