<div style="padding: 2rem;">
    <p>Olá {{ $venda->cliente->nome }}</p>
    <p>Documento: {{ $venda->documento }}</p>
    <p>Data: {{ $venda->data->format('d/m/Y') }}</p>
    <p>Forma de pagamento: {{ $venda->forma_pagamento->descricao }}</p>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Valor unitário</th>
                <th>Valor total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venda->venda_itens as $item)
                <tr>
                    <td>{{ $item->produto->descricao }}</td>
                    <td>{{ $item->quantidade }}</td>
                    <td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>Valor da venda: R$ {{ number_format($venda->valor, 2, ',', '.') }}</p>
</div>
