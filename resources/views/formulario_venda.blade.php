@extends('template')

@section('titulo', 'Vendas')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Cadastro de venda</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('venda/listar') }}">Voltar</a>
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
    <form action="{{ url('venda/salvar') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="form-field">
                <label for="id">ID</label>
                <input readonly type="text" id="id" name="id" value="{{ $venda->id }}">
            </div>
            <div class="form-field">
                <label for="documento">Documento</label>
                <input type="text" id="documento" name="documento" value="{{ old('documento', $venda->documento) }}">
            </div>
            <div class="form-field">
                <label for="data">Data</label>
                <input type="date" id="data" name="data" value="{{ old('data', $venda->data->format('Y-m-d')) }}">
            </div>
            <div class="form-field">
                <label for="valor">Valor</label>
                <input readonly type="text" id="valor" value="{{ number_format($venda->valor, 2, ',', '.') }}">
            </div>
            <div class="form-field">
                <label for="cliente_id">Cliente</label>
                <select id="cliente_id" name="cliente_id">
                    @foreach ($clientes as $cliente)
                        <option {{ $cliente->id == old('cliente_id', $venda->cliente_id) ? 'selected' : '' }} value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="forma_pagamento_id">Forma de pagamento</label>
                <select id="forma_pagamento_id" name="forma_pagamento_id">
                    @foreach ($formas as $forma)
                        <option {{ $forma->id == old('forma_pagamento_id', $venda->forma_pagamento_id) ? 'selected' : '' }} value="{{ $forma->id }}">{{ $forma->descricao }}</option>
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
