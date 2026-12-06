@extends('template')

@section('titulo', 'Produtos')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Produtos</h1>
        <p class="page-subtitle">Preço de venda calculado pela margem da categoria.</p>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="{{ url('produto/novo') }}">Novo produto</a>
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
                    <th>Arquivo</th>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Categoria</th>
                    <th>Valor compra</th>
                    <th>Valor venda</th>
                    <th>Estoque</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produtos as $produto)
                    <tr>
                        <td>
                            @if ($produto->arquivo != '')
                                <img src="{{ url('storage/fotos/'.$produto->arquivo) }}" alt="" style="width: 40px;">
                            @endif
                        </td>
                        <td>{{ $produto->id }}</td>
                        <td>{{ $produto->descricao }}</td>
                        <td>{{ $produto->categoria->descricao }}</td>
                        <td>R$ {{ number_format($produto->valor_compra, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($produto->valor_venda, 2, ',', '.') }}</td>
                        <td>{{ $produto->quantidade_estoque }}</td>
                        <td><a class="table-action" href="{{ url('produto/editar/'.$produto->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('produto/excluir/'.$produto->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="9">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $produtos->links('paginacao') }}
</section>
@endsection
