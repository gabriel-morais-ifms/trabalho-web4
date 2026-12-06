@extends('template')

@section('titulo', 'Categorias')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Cadastro de categoria</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('categoria/listar') }}">Voltar</a>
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
    <form action="{{ url('categoria/salvar') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="id">ID</label>
                <input readonly type="text" id="id" name="id" value="{{ $categoria->id }}">
            </div>
            <div class="form-field">
                <label for="descricao">Descrição</label>
                <input type="text" id="descricao" name="descricao" value="{{ old('descricao', $categoria->descricao) }}">
            </div>
            <div class="form-field">
                <label for="margem_lucro">Margem de lucro (%)</label>
                <input type="number" step="0.01" min="0" id="margem_lucro" name="margem_lucro" value="{{ old('margem_lucro', $categoria->margem_lucro) }}">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar</button>
        </div>
    </form>
</section>
@endsection
