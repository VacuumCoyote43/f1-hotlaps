<?php

namespace App\Http\Controllers;

use App\Models\Piloto;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pilotos = Piloto::all();
        return view('users.index', compact('user', 'pilotos'));
    }

    //update
    public function update(Request $request)
    {
        $user = auth()->user();
        $user->update($request->all());
        return response()->json($user, 200);
    }
}
