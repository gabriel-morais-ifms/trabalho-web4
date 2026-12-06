@extends('template')

@section('titulo', 'Compras')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Compras</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="{{ url('compra/novo') }}">Nova compra</a>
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
                    <th>Fornecedor</th>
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
                @forelse ($compras as $compra)
                    <tr>
                        <td>{{ $compra->id }}</td>
                        <td>{{ $compra->documento }}</td>
                        <td>{{ $compra->fornecedor->nome }}</td>
                        <td>{{ $compra->data->format('d/m/Y') }}</td>
                        <td>{{ $compra->forma_pagamento->descricao }}</td>
                        <td>R$ {{ number_format($compra->valor, 2, ',', '.') }}</td>
                        <td><a class="table-action" href="{{ url('compra/itens/'.$compra->id) }}"><i data-lucide="list"></i></a></td>
                        <td>
                            @if ($compra->contas_pagar_count == 0)
                                <a class="button button-light button-small" href="{{ url('compra/finalizar/'.$compra->id) }}">Finalizar</a>
                            @else
                                Contas geradas
                            @endif
                        </td>
                        <td><a class="table-action" href="{{ url('compra/editar/'.$compra->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('compra/excluir/'.$compra->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="10">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $compras->links('paginacao') }}
</section>
@endsection
