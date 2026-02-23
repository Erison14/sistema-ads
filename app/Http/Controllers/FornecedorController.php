<?php

namespace App\Http\Controllers;

class FornecedorController extends Controller
{
    
    public function index($nome, $status, $categoria) 
    { 
        return view('fornecedores', compact('nome', 'status', 'categoria')); 
    }
}
