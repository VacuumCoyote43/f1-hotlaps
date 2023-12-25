<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{

    //search
    public function search(Request $request)
    {
        $tags = Tag::where('name', 'like', '%' . $request->search . '%')
        ->select('id', 'name as term')
        ->get()->pluck('term', 'id');
        //return for select2 data format

        $tags = $tags->map(function ($tag, $key) {
            return ['id' => $key, 'text' => $tag];
        });

        return response()->json($tags);
    }
}
