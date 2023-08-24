<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use Illuminate\Http\Request;

class JuegoController extends Controller
{

    //search
    public function search(Request $request)
    {
        $juegos = Juego::where('nombre', 'like', '%' . $request->search . '%')
        ->select('id', 'nombre as term')
        ->get()->pluck('term', 'id');
        //return for select2 data format

        $juegos = $juegos->map(function ($juego, $key) {
            return ['id' => $key, 'text' => $juego];
        });

        return response()->json($juegos);
    }
}
