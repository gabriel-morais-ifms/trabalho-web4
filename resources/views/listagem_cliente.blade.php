@extends('template')

@section('titulo', 'Clientes')

@section('conteudo')
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTÃO COMERCIAL</p>
        <h1>Clientes</h1>
    </div>
    <div class="heading-actions">
        <a class="button button-primary" href="{{ url('cliente/novo') }}">Novo cliente</a>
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
                    <th>Nome</th>
                    <th>Documento</th>
                    <th>E-mail</th>
                    <th>Endereço</th>
                    <th>Telefone</th>
                    <th>Editar</th>
                    <th>Excluir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td>{{ $cliente->nome }}</td>
                        <td>{{ $cliente->documento }}</td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->endereco }}</td>
                        <td>{{ $cliente->telefone }}</td>
                        <td><a class="table-action" href="{{ url('cliente/editar/'.$cliente->id) }}"><i data-lucide="pencil"></i></a></td>
                        <td><a class="table-action delete" href="{{ url('cliente/excluir/'.$cliente->id) }}"><i data-lucide="trash-2"></i></a></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="8">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $clientes->links('paginacao') }}
</section>
@endsection
