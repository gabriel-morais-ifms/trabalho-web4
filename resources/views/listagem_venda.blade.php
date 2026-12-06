@extends('template')

@section('titulo', 'Vendas')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Vendas</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="{{ url('venda/novo') }}">Nova venda</a>
    </div>
</div>

@if (session('erro'))
    <div class="errors">{{ session('erro') }}</div>
@endif

<section class="panel">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Documento</th>
                    <th>Cliente</th>
                    <th>Data</th>
                    <th>Forma de pagamento</th>
                    <th>Valor</th>
                    <th>Itens</th>
                    <th>Finalizar</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vendas as $venda)
                    <tr>
                        <td>{{ $venda->id }}</td>
                        <td>{{ $venda->documento }}</td>
                        <td>{{ $venda->cliente->nome }}</td>
                        <td>{{ $venda->data->format('d/m/Y') }}</td>
                        <td>{{ $venda->forma_pagamento->descricao }}</td>
                        <td>R$ {{ number_format($venda->valor, 2, ',', '.') }}</td>
                        <td><a class="table-action" href="{{ url('venda/itens/'.$venda->id) }}"><i data-lucide="list"></i></a></td>
                        <td>
                            @if ($venda->contas_receber_count == 0)
                                <a class="button button-light button-small" href="{{ url('venda/finalizar/'.$venda->id) }}">Finalizar</a>
                            @else
                                Contas geradas
                            @endif
                        </td>
                        <td><a class="table-action" href="{{ url('venda/editar/'.$venda->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('venda/excluir/'.$venda->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="10">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $vendas->links('paginacao') }}
</section>
@endsection
