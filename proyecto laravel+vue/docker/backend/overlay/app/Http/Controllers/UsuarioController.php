<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function index()
    {
        return response()->json(DB::table('usuarios')->orderBy('id', 'desc')->get());
    }
}

