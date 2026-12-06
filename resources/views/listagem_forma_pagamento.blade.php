@extends('template')

@section('titulo', 'Formas de pagamento')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Formas de pagamento</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="{{ url('forma_pagamento/novo') }}">Nova forma</a>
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
                    <th>Descrição</th>
                    <th>Número de parcelas</th>
                    <th>Itens</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($formas as $forma)
                    <tr>
                        <td>{{ $forma->id }}</td>
                        <td>{{ $forma->descricao }}</td>
                        <td>{{ $forma->numero_parcelas }}</td>
                        <td><a class="table-action" href="{{ url('forma_pagamento/itens/'.$forma->id) }}"><i data-lucide="list"></i></a></td>
                        <td><a class="table-action" href="{{ url('forma_pagamento/editar/'.$forma->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('forma_pagamento/excluir/'.$forma->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="6">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $formas->links('paginacao') }}
</section>
@endsection
