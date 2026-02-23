<nav>
    <a href="{{ route('site.index') }}">Home</a>
    <a href="{{ route('site.sobrenos') }}">Sobre</a>
    <a href="{{ route('site.contato') }}">Contato</a>
    <a href="{{ route('site.login') }}">Login</a>
    <a href="{{ route('app.clientes') }}">Clientes</a>
    <a href="{{ route('site.index') }}">Home</a>
    <a href="{{ route('app.fornecedores', ['nome' => 'Samsumg', 'status' => 'ativo', 'categoria' => 'importado']) }}">Fornecedor Ativo</a>
    <a href="{{ route('app.fornecedores', ['nome' => 'LG', 'status' => 'inativo', 'categoria' => 'nacional']) }}">Fornecedor Inativo</a>
    <a href="{{ route('app.produtos') }}">Produtos</a>
</nav>