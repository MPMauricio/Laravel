<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpParser\Node\Expr\PostDec;

class ProductoController extends Controller
{
    public function index()
    {
        return view('producto');
    }

    public function mostrar()
    {
        return "metodo mostrar";
    }

    public function crear()
    {
        return view ("crear");
    }

    public function show ($POST)
    {
        return "Aca se mandó un valor como parámetro: $POST";


    }
    public function dataformulario(Request $request)
    {
        // Procesa los datos del formulario aquí
        return $request->input('nombre');
    }
}



