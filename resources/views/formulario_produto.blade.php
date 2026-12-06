@extends('template')

@section('titulo', 'Produtos')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Cadastro de produto</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('produto/listar') }}">Voltar</a>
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
    @if ($produto->arquivo != '')
        <img src="{{ url('storage/fotos/'.$produto->arquivo) }}" alt="" style="width: 120px; margin-bottom: 16px;">
    @endif

    <form action="{{ url('produto/salvar') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="id">ID</label>
                <input readonly type="text" id="id" name="id" value="{{ $produto->id }}">
            </div>
            <div class="form-field">
                <label for="descricao">Descrição</label>
                <input type="text" id="descricao" name="descricao" value="{{ old('descricao', $produto->descricao) }}">
            </div>
            <div class="form-field">
                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id">
                    @foreach ($categorias as $categoria)
                        <option {{ $categoria->id == old('categoria_id', $produto->categoria_id) ? 'selected' : '' }} value="{{ $categoria->id }}">{{ $categoria->descricao }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="valor_compra">Valor de compra</label>
                <input type="number" step="0.01" min="0" id="valor_compra" name="valor_compra" value="{{ old('valor_compra', $produto->valor_compra) }}">
            </div>
            <div class="form-field">
                <label for="valor_venda">Valor de venda</label>
                <input readonly type="text" id="valor_venda" value="{{ number_format($produto->valor_venda, 2, ',', '.') }}">
            </div>
            <div class="form-field">
                <label for="quantidade_estoque">Quantidade em estoque</label>
                <input type="number" step="1" min="0" id="quantidade_estoque" name="quantidade_estoque" value="{{ old('quantidade_estoque', $produto->quantidade_estoque) }}">
            </div>
            <div class="form-field full-width">
                <label for="arquivo">Arquivo</label>
                <input type="file" id="arquivo" name="arquivo">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar</button>
        </div>
    </form>
</section>
@endsection
