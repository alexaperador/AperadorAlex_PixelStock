<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Http\Controllers\Controller;
use App\Models\Producte;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();

        return view('productes.index', compact('productes'));
    }

    public function perPlataforma(Plataforma $plataforma) {
        $productes = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();

        return view('productes.index', compact('productes', 'plataforma'));
    }
}
