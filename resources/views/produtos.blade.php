@extends('layouts.app')
@section('title', 'Produtos')
@section('content')
    <h1>Listagem de Produtos</h1>

    {{-- Desafio Final --}}
    @if(isset($nome) && isset($preco))
        <p>Produto Selecionado: <strong>{{ $nome }}</strong> - R$ {{ number_format($preco, 2, ',', '.') }}</p>
    @else
        <p><em>Nenhum detalhe de produto específico na URL.</em></p>
    @endif

    <hr>
    <ul>
        @forelse($produtos as $p)
            <li>{{ $p['nome'] }} - R$ {{ $p['preco'] }}</li>
        @empty
            <p>Lista vazia.</p>
        @endforelse
    </ul>
@endsection