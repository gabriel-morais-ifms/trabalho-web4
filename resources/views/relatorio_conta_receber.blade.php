@extends('template')

@section('titulo', 'Relatórios')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Relatório de contas a receber</h1>
        <p class="page-subtitle">Período pela data da venda.</p>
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
    <form action="{{ url('conta_receber/relatorio') }}" method="GET">
        <div class="form-grid">
            <div class="form-field">
                <label for="inicio">Data inicial</label>
                <input type="date" id="inicio" name="inicio" value="{{ $inicio }}">
            </div>
            <div class="form-field">
                <label for="fim">Data final</label>
                <input type="date" id="fim" name="fim" value="{{ $fim }}">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Filtrar</button>
        </div>
    </form>
</section>

<div class="stats-grid" style="margin-top: 18px;">
    <article class="stat-card orange">
        <div class="stat-top"><span>Não pagos vencidos</span></div>
        <strong>R$ {{ number_format($vencidos, 2, ',', '.') }}</strong>
    </article>
    <article class="stat-card teal">
        <div class="stat-top"><span>Não pagos a vencer</span></div>
        <strong>R$ {{ number_format($a_vencer, 2, ',', '.') }}</strong>
    </article>
    <article class="stat-card green">
        <div class="stat-top"><span>Pagos</span></div>
        <strong>R$ {{ number_format($pagos, 2, ',', '.') }}</strong>
    </article>
</div>

<section class="panel">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Documento</th>
                    <th>Cliente</th>
                    <th>Data da venda</th>
                    <th>Vencimento</th>
                    <th>Valor</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lista as $conta)
                    <tr>
                        <td>{{ $conta->documento }}</td>
                        <td>{{ $conta->cliente->nome }}</td>
                        <td>{{ $conta->venda->data->format('d/m/Y') }}</td>
                        <td>{{ $conta->data_vencimento->format('d/m/Y') }}</td>
                        <td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td>
                        <td>
                            @if ($conta->data_pagamento)
                                Pago
                            @elseif ($conta->data_vencimento->format('Y-m-d') < date('Y-m-d'))
                                Não pago vencido
                            @else
                                Não pago a vencer
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="6">Nenhum registro no período.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $lista->links('paginacao') }}
</section>
@endsection
