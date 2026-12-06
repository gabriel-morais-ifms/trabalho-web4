@extends('template')

@section('titulo', 'Compras')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Itens da compra {{ $compra->documento }}</h1>
        <p class="page-subtitle">{{ $compra->fornecedor->nome }} · {{ $compra->data->format('d/m/Y') }} · {{ $compra->forma_pagamento->descricao }} · R$ {{ number_format($compra->valor, 2, ',', '.') }}</p>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('compra/listar') }}">Voltar</a>
        @if ($compra->contas_pagar()->count() == 0)
            <a class="button button-primary" href="{{ url('compra/finalizar/'.$compra->id) }}">Finalizar</a>
        @endif
    </div>
</div>

@if (session('erro'))
    <div class="errors">{{ session('erro') }}</div>
@endif

@if ($errors->any())
    <div class="errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($compra->contas_pagar()->count() == 0)
<section class="panel">
    <form action="{{ url('compra/itens/salvar') }}" method="POST">
        @csrf
        <input type="hidden" name="compra_id" value="{{ $compra->id }}">
        <input type="hidden" name="id" value="{{ $item->id }}">
        <div class="form-grid">
            <div class="form-field">
                <label for="produto_id">Produto</label>
                <select id="produto_id" name="produto_id">
                    @foreach ($produtos as $produto)
                        <option {{ $produto->id == old('produto_id', $item->produto_id) ? 'selected' : '' }} value="{{ $produto->id }}">{{ $produto->descricao }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="quantidade">Quantidade</label>
                <input type="number" step="1" min="1" id="quantidade" name="quantidade" value="{{ old('quantidade', $item->quantidade) }}">
            </div>
            <div class="form-field">
                <label for="valor_unitario">Valor unitário</label>
                <input type="number" step="0.01" min="0" id="valor_unitario" name="valor_unitario" value="{{ old('valor_unitario', $item->valor_unitario) }}">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar item</button>
        </div>
    </form>
</section>
@endif

<section class="panel" style="margin-top: 18px;">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Valor unitário</th>
                    <th>Valor total</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($compra->compra_itens as $compra_item)
                    <tr>
                        <td>{{ $compra_item->produto->descricao }}</td>
                        <td>{{ $compra_item->quantidade }}</td>
                        <td>R$ {{ number_format($compra_item->valor_unitario, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($compra_item->valor_total, 2, ',', '.') }}</td>
                        <td>
                            @if ($compra->contas_pagar()->count() == 0)
                                <a class="table-action" href="{{ url('compra/item/editar/'.$compra_item->id) }}"><i data-lucide="pencil"></i></a>
                            @endif
                        </td>
                        <td>
                            @if ($compra->contas_pagar()->count() == 0)
                                <a class="table-action delete" href="{{ url('compra/item/excluir/'.$compra_item->id) }}"><i data-lucide="trash-2"></i></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="6">Nenhum item cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
