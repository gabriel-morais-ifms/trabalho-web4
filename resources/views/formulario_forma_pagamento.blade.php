@extends('template')

@section('titulo', 'Formas de pagamento')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Cadastro de forma de pagamento</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('forma_pagamento/listar') }}">Voltar</a>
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
    <form action="{{ url('forma_pagamento/salvar') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="id">ID</label>
                <input readonly type="text" id="id" name="id" value="{{ $forma->id }}">
            </div>
            <div class="form-field">
                <label for="descricao">Descrição</label>
                <input type="text" id="descricao" name="descricao" value="{{ old('descricao', $forma->descricao) }}">
            </div>
            <div class="form-field">
                <label for="numero_parcelas">Número de parcelas</label>
                <input type="number" step="1" min="1" id="numero_parcelas" name="numero_parcelas" value="{{ old('numero_parcelas', $forma->numero_parcelas) }}">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar</button>
        </div>
    </form>
</section>
@endsection
