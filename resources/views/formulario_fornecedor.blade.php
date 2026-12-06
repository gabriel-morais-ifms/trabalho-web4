@extends('template')

@section('titulo', 'Fornecedores')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Cadastro de fornecedor</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('fornecedor/listar') }}">Voltar</a>
    </div>
</div>

@if ($errors->any())
    <div class="errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="panel">
    <form action="{{ url('fornecedor/salvar') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="id">ID</label>
                <input readonly type="text" id="id" name="id" value="{{ $fornecedor->id }}">
            </div>
            <div class="form-field">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="{{ old('nome', $fornecedor->nome) }}">
            </div>
            <div class="form-field">
                <label for="documento">Documento</label>
                <input type="text" id="documento" name="documento" value="{{ old('documento', $fornecedor->documento) }}">
            </div>
            <div class="form-field">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email', $fornecedor->email) }}">
            </div>
            <div class="form-field">
                <label for="endereco">Endereço</label>
                <input type="text" id="endereco" name="endereco" value="{{ old('endereco', $fornecedor->endereco) }}">
            </div>
            <div class="form-field">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="{{ old('telefone', $fornecedor->telefone) }}">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar</button>
        </div>
    </form>
</section>
@endsection
