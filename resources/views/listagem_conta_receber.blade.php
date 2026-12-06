@extends('template')

@section('titulo', 'Contas a receber')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Contas a receber</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('conta_receber/relatorio') }}">Relatório</a>
    </div>
</div>

<section class="panel">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Documento</th>
                    <th>Cliente</th>
                    <th>Venda</th>
                    <th>Vencimento</th>
                    <th>Valor</th>
                    <th>Pagamento</th>
                    <th>Situação</th>
                    <th>Baixa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contas as $conta)
                    <tr>
                        <td>{{ $conta->id }}</td>
                        <td>{{ $conta->documento }}</td>
                        <td>{{ $conta->cliente->nome }}</td>
                        <td>{{ $conta->venda_id }}</td>
                        <td>{{ $conta->data_vencimento->format('d/m/Y') }}</td>
                        <td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td>
                        <td>{{ $conta->data_pagamento ? $conta->data_pagamento->format('d/m/Y') : '—' }}</td>
                        <td>
                            @if ($conta->data_pagamento)
                                <span class="status status-paid">Pago</span>
                            @elseif ($conta->data_vencimento->format('Y-m-d') < date('Y-m-d'))
                                <span class="status status-late">Vencido</span>
                            @else
                                <span class="status status-pending">Aberto</span>
                            @endif
                        </td>
                        <td>
                            @if ($conta->data_pagamento == null)
                                <a class="button button-light button-small" href="{{ url('conta_receber/baixar/'.$conta->id) }}">Dar baixa</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="9">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $contas->links('paginacao') }}
</section>
@endsection
