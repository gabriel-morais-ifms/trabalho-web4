@extends('template')

@section('titulo', 'Categorias')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Categorias</h1>
        <p class="page-subtitle">Descrição e margem de lucro.</p>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="{{ url('categoria/novo') }}">Nova categoria</a>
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
                    <th>Margem (%)</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->id }}</td>
                        <td>{{ $categoria->descricao }}</td>
                        <td>{{ number_format($categoria->margem_lucro, 2, ',', '.') }}</td>
                        <td><a class="table-action" href="{{ url('categoria/editar/'.$categoria->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('categoria/excluir/'.$categoria->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="5">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $categorias->links('paginacao') }}
</section>
@endsection
