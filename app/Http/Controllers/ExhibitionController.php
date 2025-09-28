<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class ExhibitionController extends Controller
{
    public function index()
    {
        $exhibitions = DB::table('exhibitions')->get();
        return view('exhibition', compact('exhibitions'));
    }
}

