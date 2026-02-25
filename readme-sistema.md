# Sistema Web - Atividade Laravel (ADS)

Este projeto é um mini sistema desenvolvido com o framework **Laravel 12**, aplicando o padrão **MVC (Model-View-Controller)** e o motor de templates **Blade**. Atividade integrante da disciplina de Programação Web I.

## 🚀 Funcionalidades e Requisitos Atendidos

### 1. Rotas e Controllers
- Configuração de rotas principais: `/`, `/sobrenos`, `/contato` e `/login`.
- Agrupamento de rotas com prefixo `/app` para a área restrita: `/app/clientes`, `/app/fornecedores` e `/app/produtos`.
- Todos os Controllers criados via Artisan e devidamente vinculados às rotas.

### 2. Parâmetros na URL
- **Fornecedores:** A rota `/app/fornecedores/{nome}/{status}/{categoria}` recebe parâmetros obrigatórios. 
  - O sistema exibe o status dinamicamente utilizando a condicional `@if` (Ex: Ativo em verde, Inativo em vermelho).
- **Produtos (Desafio):** Rota `/app/produtos/{nome?}/{preco?}` com parâmetros opcionais.
  - Exibe mensagem padrão caso os parâmetros não sejam informados.

### 3. Template Engine (Blade)
- **Layout Base:** Uso de `@extends` e `@yield` para manter a estrutura HTML única (conforme template fornecido).
- **Subviews:** Inclusão de menu de navegação dinâmico via `@include`.
- **Listagem Dinâmica:** Uso de `@foreach` (ou `@forelse`) para listar um array de produtos vindo do controller.

---

## 🛠️ Como rodar o projeto localmente

1. **Clone o repositório:**
   ```bash
   git clone [https://github.com/Erison14/sistema-ads.git]
Entre na pasta e instale as dependências:

cd sistema-ads
composer install
Configure o ambiente:


cp .env.example .env
php artisan key:generate
Inicie o servidor:


php artisan serve
Acesse no navegador:
http://127.0.0.1:8000

👨‍💻 Desenvolvedor
Curso: Análise e Desenvolvimento de Sistemas (ADS)

Instituição: IFCE Campus Boa Viagem

Erison Oliveira de Sousa


---
