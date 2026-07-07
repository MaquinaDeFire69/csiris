<?php

namespace App\Http\Controllers\Enlace\Sancionados;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SancionadosReporteController extends Controller
{
    public function index()
    {
        return view('enlace.sancionados.index');
    }
}