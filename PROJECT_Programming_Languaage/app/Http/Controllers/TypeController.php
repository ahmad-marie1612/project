<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TypeController extends Controller
{
    public function get_types()
    {
        $types = \App\Models\Type::all();
        return response()->json($types);
    }
}
