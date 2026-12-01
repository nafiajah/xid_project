<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function index()
    {
        $ekskuls = Ekskul::all();
        return view('listekskul', compact('ekskuls'));
    }

    public function show($id)
    {
        $ekskuls = Ekskul::findOrFail($id);
        return view('showekskul', compact('ekskuls'));
    }
    
} 
