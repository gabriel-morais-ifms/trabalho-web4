@extends('template')

@section('titulo', 'Vendas')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Itens da venda {{ $venda->documento }}</h1>
        <p class="page-subtitle">{{ $venda->cliente->nome }} · {{ $venda->data->format('d/m/Y') }} · {{ $venda->forma_pagamento->descricao }} · R$ {{ number_format($venda->valor, 2, ',', '.') }}</p>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('venda/listar') }}">Voltar</a>
        @if ($venda->contas_receber()->count() == 0)
            <a class="button button-primary" href="{{ url('venda/finalizar/'.$venda->id) }}">Finalizar</a>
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

@if ($venda->contas_receber()->count() == 0)
<section class="panel">
    <form action="{{ url('venda/itens/salvar') }}" method="POST">
        @csrf
        <input type="hidden" name="venda_id" value="{{ $venda->id }}">
        <input type="hidden" name="id" value="{{ $item->id }}">
        <div class="form-grid">
            <div class="form-field">
                <label for="produto_id">Produto</label>
                <select id="produto_id" name="produto_id">
                    @foreach ($produtos as $produto)
                        <option {{ $produto->id == old('produto_id', $item->produto_id) ? 'selected' : '' }} value="{{ $produto->id }}">{{ $produto->descricao }} — R$ {{ number_format($produto->valor_venda, 2, ',', '.') }} (estoque {{ $produto->quantidade_estoque }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field">
                <label for="quantidade">Quantidade</label>
                <input type="number" step="1" min="1" id="quantidade" name="quantidade" value="{{ old('quantidade', $item->quantidade) }}">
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
                @forelse ($venda->venda_itens as $venda_item)
                    <tr>
                        <td>{{ $venda_item->produto->descricao }}</td>
                        <td>{{ $venda_item->quantidade }}</td>
                        <td>R$ {{ number_format($venda_item->valor_unitario, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($venda_item->valor_total, 2, ',', '.') }}</td>
                        <td>
                            @if ($venda->contas_receber()->count() == 0)
                                <a class="table-action" href="{{ url('venda/item/editar/'.$venda_item->id) }}"><i data-lucide="pencil"></i></a>
                            @endif
                        </td>
                        <td>
                            @if ($venda->contas_receber()->count() == 0)
                                <a class="table-action delete" href="{{ url('venda/item/excluir/'.$venda_item->id) }}"><i data-lucide="trash-2"></i></a>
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
