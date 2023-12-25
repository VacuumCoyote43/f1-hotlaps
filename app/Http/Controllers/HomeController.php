<?php

namespace App\Http\Controllers;

use App\Models\Competicion;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $mis_competiciones = Competicion::where('user_id', auth()->user()->id)->with('tags')->orderBy('id','desc')->limit(5)->get();
        $competiciones_participacion = Competicion::whereHas('users', function ($query) {
            $query->where('user_id', auth()->user()->id);
        })->with('tags')->orderBy('id','desc')->limit(5)->get();

        return view('home', compact('mis_competiciones', 'competiciones_participacion'));
    }
}
