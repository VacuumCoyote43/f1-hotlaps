<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{

    //search
    public function search(Request $request)
    {
        $vehiculos = Vehiculo::where('modelo', 'like', '%' . $request->search . '%')
        ->select('id', 'modelo as term')
        ->get()->pluck('term', 'id');
        //return for select2 data format

        $vehiculos = $vehiculos->map(function ($vehiculo, $key) {
            return ['id' => $key, 'text' => $vehiculo];
        });

        return response()->json($vehiculos);
    }
}
