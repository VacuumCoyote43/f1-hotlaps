<?php

namespace App\Http\Controllers;

use App\Models\Piloto;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index($id = null)
    {
        if(is_null($id)){
            $user = auth()->user();
        }else{
            $user = User::find($id);
        }
        $pilotos = Piloto::all();
        return view('users.editar', compact('user', 'pilotos'));
    }

    //update
    public function update(Request $request, $id = null)
    {
        if(is_null($id)){
            $user = auth()->user();
        }else{
            $user = User::find($id);
        }
        $user->update($request->all());
        return response()->json($user, 200);
    }

    //listado

    public function listado(Request $request)
    {
        $users = User::query();

        if(!empty($request->input('name'))){
            $name = $request->input('name');
            $users = $users->where('name', 'like', '%'.$name.'%');
        }

        if(!empty($request->input('email'))){
            $email = $request->input('email');
            $users = $users->where('email', 'like', '%'.$email.'%');
        }

        //dorsal
        if(!empty($request->input('dorsal')) ){
            $dorsal = $request->input('dorsal');
            $users = $users->where('dorsal',$dorsal);
        }

        $users = $users->paginate(10)->appends(['tipo' => 0]);

        return view('users.listado', compact('users'));
    }
}
