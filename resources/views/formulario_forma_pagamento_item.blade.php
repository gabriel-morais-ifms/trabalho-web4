@extends('template')

@section('titulo', 'Formas de pagamento')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>{{ $forma->descricao }}</h1>
        <p class="page-subtitle">Parcelas: {{ $forma->numero_parcelas }}. Cada item tem a porcentagem e o dia do vencimento.</p>
    </div>
    <div class="heading-actions">
        <a class="button button-light" href="{{ url('forma_pagamento/listar') }}">Voltar</a>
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
    <form action="{{ url('forma_pagamento/itens/salvar') }}" method="POST">
        @csrf
        <input type="hidden" name="forma_pagamento_id" value="{{ $forma->id }}">
        <input type="hidden" name="id" value="{{ $item->id }}">
        <div class="form-grid">
            <div class="form-field">
                <label for="porcentagem">Porcentagem</label>
                <input type="number" step="0.01" min="0" id="porcentagem" name="porcentagem" value="{{ old('porcentagem', $item->porcentagem) }}">
            </div>
            <div class="form-field">
                <label for="dia">Dia</label>
                <input type="number" step="1" min="0" id="dia" name="dia" value="{{ old('dia', $item->dia) }}">
            </div>
        </div>
        <div class="heading-actions" style="margin-top: 16px;">
            <button class="button button-primary" type="submit">Salvar item</button>
        </div>
    </form>
</section>

<section class="panel" style="margin-top: 18px;">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Porcentagem</th>
                    <th>Dia</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($forma->forma_pagamento_itens as $parcela)
                    <tr>
                        <td>{{ number_format($parcela->porcentagem, 2, ',', '.') }}%</td>
                        <td>{{ $parcela->dia }}</td>
                        <td><a class="table-action" href="{{ url('forma_pagamento/item/editar/'.$parcela->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('forma_pagamento/item/excluir/'.$parcela->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="4">Nenhum item cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
