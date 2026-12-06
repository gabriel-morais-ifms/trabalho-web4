@extends('template')

@section('titulo', 'Compras')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Cadastro de compra</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('compra/listar') }}">Voltar</a>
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
    <form action="{{ url('compra/salvar') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="id">ID</label>
                <input readonly type="text" id="id" name="id" value="{{ $compra->id }}">
            </div>
            <div class="form-field">
                <label for="documento">Documento</label>
                <input type="text" id="documento" name="documento" value="{{ old('documento', $compra->documento) }}">
            </div>
            <div class="form-field">
                <label for="data">Data</label>
                <input type="date" id="data" name="data" value="{{ old('data', $compra->data->format('Y-m-d')) }}">
            </div>
            <div class="form-field">
                <label for="valor">Valor</label>
                <input readonly type="text" id="valor" value="{{ number_format($compra->valor, 2, ',', '.') }}">
            </div>
            <div class="form-field">
                <label for="fornecedor_id">Fornecedor</label>
                <select id="fornecedor_id" name="fornecedor_id">
                    @foreach ($fornecedores as $fornecedor)
                        <option {{ $fornecedor->id == old('fornecedor_id', $compra->fornecedor_id) ? 'selected' : '' }} value="{{ $fornecedor->id }}">{{ $fornecedor->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="forma_pagamento_id">Forma de pagamento</label>
                <select id="forma_pagamento_id" name="forma_pagamento_id">
                    @foreach ($formas as $forma)
                        <option {{ $forma->id == old('forma_pagamento_id', $compra->forma_pagamento_id) ? 'selected' : '' }} value="{{ $forma->id }}">{{ $forma->descricao }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar</button>
        </div>
    </form>
</section>
@endsection
