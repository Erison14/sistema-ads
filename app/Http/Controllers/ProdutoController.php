<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index($nome = null, $preco = null) {
    $produtos = [
        ['nome' => 'Monitor LED', 'preco' => 800.00],
        ['nome' => 'Teclado Mecânico', 'preco' => 250.00],
        ['nome' => 'Mouse Gamer', 'preco' => 150.00],
        ['nome' => 'Headset 7.1', 'preco' => 400.00],
    ];
    return view('produtos', compact('nome', 'preco', 'produtos'));
}
}
