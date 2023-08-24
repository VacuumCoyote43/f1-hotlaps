<?php

namespace App\Http\Controllers;

use App\Models\Piloto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required|unique:users,name,'.\Illuminate\Validation\Rule::unique('users')->ignore($id),
                'email' => 'required|unique:users,email,'.\Illuminate\Validation\Rule::unique('users')->ignore($id),
                'dorsal' => 'required|unique:users,dorsal,'.\Illuminate\Validation\Rule::unique('users')->ignore($id),
                'piloto_id' => 'required',
            ]);

            if(is_null($id)){
                $user = auth()->user();
            }else{
                $user = User::find($id);
            }

            $user->update($request->all());
            DB::commit();

            return response()->json(['mensaje' => 'El usuario ha sido modificado correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), 500);
        }
    }

    //create
    public function create(Request $request)
    {
        $crear = true;
        $pilotos = Piloto::all();
        return view('users.editar', compact('crear', 'pilotos'));
    }

    //store
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => 'required|unique:users',
                'email' => 'required|unique:users',
                'password' => 'required',
                'dorsal' => 'required|unique:users',
                'piloto_id' => 'required',
            ]);

            $request->merge([
                'password' => bcrypt($request->input('password'))
            ]);



            $user = User::create($request->all());
            DB::commit();
            return response()->json(['mensaje' => 'Usuario creado correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json($e->getMessage(), 500);
        }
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
