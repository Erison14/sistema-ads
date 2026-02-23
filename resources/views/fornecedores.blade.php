@extends('layouts.app')
@section('title', 'Fornecedores')

@section('content')
    <h1>Detalhes do Fornecedor</h1>
    <p><strong>Nome:</strong> {{ $nome }}</p>
    <p><strong>Categoria:</strong> {{ $categoria }}</p>
    
    <p><strong>Status:</strong> 
        @if($status == 'ativo')
            <span style="color: green;">✔ ATIVO</span>
        @else
            <span style="color: red;">✘ INATIVO</span>
        @endif
    </p>
@endsection