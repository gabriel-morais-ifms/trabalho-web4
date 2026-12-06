# Gestão Comercial

Sistema de compras e vendas. A loja compra produto de fornecedor, guarda no estoque com um preço de venda, vende para cliente e acompanha o que ainda tem que pagar e o que ainda tem que receber.

O banco é SQLite. O acesso usa o Laravel Breeze. As listagens paginam de 10 em 10.

## Como as partes se relacionam

O produto fica no centro. A categoria só define o preço de venda. A compra aumenta o estoque e troca o custo. A venda lê esse preço e diminui o estoque. A forma de pagamento não mexe no produto: ela divide o total da compra ou da venda em contas. A baixa encerra a conta. O relatório só lê as contas a receber.

| Parte | Para que serve | Liga com |
| --- | --- | --- |
| Categoria | Guarda a margem de lucro do grupo de produtos | Produto |
| Produto | O que entra e sai do estoque: custo, preço de venda, quantidade e arquivo | Categoria, item de compra, item de venda |
| Fornecedor | De quem a loja compra | Compra e conta a pagar |
| Cliente | Para quem a loja vende. O e-mail recebe os dados da venda | Venda e conta a receber |
| Forma de pagamento | Descrição e número de parcelas. Cada item tem a porcentagem e o dia do vencimento | Compra e venda |
| Compra | Entrada de mercadoria: documento, fornecedor, data e itens | Produto e contas a pagar |
| Venda | Saída de mercadoria: documento, cliente, data e itens | Produto e contas a receber |
| Conta a pagar | Parcela que a loja ainda deve ao fornecedor | Compra |
| Conta a receber | Parcela que o cliente ainda deve à loja | Venda |
| Relatório | Soma das contas a receber de vendas feitas em um período | Conta a receber |

Exemplo: Mouse da categoria Informática, margem 40%, comprado a R$ 80. O preço de venda fica R$ 112. Uma compra de 2 unidades totaliza R$ 160 e soma 2 no estoque. Na forma 50% no dia 0 e 50% no dia 30, nascem duas contas a pagar de R$ 80. Uma venda de 3 unidades sai a R$ 112 cada, total R$ 336, tira 3 do estoque e gera duas contas a receber de R$ 168.

## Regras de negócio

O preço de venda não é digitado. Ele é o custo vezes a margem da categoria.

```php
$produto->valor_venda = round($produto->valor_compra * (1 + $categoria->margem_lucro / 100), 2);
```

Arquivo: `app/Http/Controllers/ProdutoController.php`, método `salvar`.

Ao alterar a margem, o preço de venda de todos os produtos daquela categoria é recalculado. O custo de cada um permanece.

Arquivo: `app/Http/Controllers/CategoriaController.php`, método `salvar`.

Ao salvar um item de compra, o estoque sobe, o valor de compra do produto passa a ser o valor unitário da compra e o preço de venda é recalculado.

Arquivo: `app/Http/Controllers/CompraController.php`, método `salvarItem`.

Ao salvar um item de venda, o valor unitário é o `valor_venda` do produto e o estoque desce. Se a quantidade for maior que o estoque, o item não é gravado.

Arquivo: `app/Http/Controllers/VendaController.php`, método `salvarItem`.

Finalizar a compra cria uma conta a pagar para cada item da forma de pagamento. O vencimento é a data da compra mais o dia da parcela. O valor é o total da compra vezes a porcentagem.

Arquivo: `app/Http/Controllers/CompraController.php`, método `finalizar`.

Finalizar a venda faz o mesmo nas contas a receber e envia um e-mail ao cliente com os dados da venda.

Arquivo: `app/Http/Controllers/VendaController.php`, método `finalizar`. O texto do e-mail está em `resources/views/email_venda.blade.php`.

A baixa grava a data de pagamento. Na conta a pagar, a situação passa para `Pago`.

Arquivos: `app/Http/Controllers/ContaPagarController.php` e `app/Http/Controllers/ContaReceberController.php`, método `baixar`.

O relatório filtra pela data da venda, não pela data de vencimento. Uma conta com data de pagamento entra em pagos. Sem pagamento e com vencimento anterior a hoje, entra em não pagos vencidos. O restante entra em não pagos a vencer.

Arquivo: `app/Http/Controllers/ContaReceberController.php`, método `relatorio`.

Depois de finalizar, os itens da compra ou da venda não podem mais ser alterados, porque as contas já foram geradas.

## Como executar depois de clonar

É preciso ter PHP 8.3 ou mais novo e o Composer instalados. Na pasta `projeto`:

```powershell
composer install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate
php artisan storage:link
php artisan serve
```

Abra [http://127.0.0.1:8000](http://127.0.0.1:8000). O banco nasce vazio, então crie a conta em **Register** e entre com ela.

Para criar o usuário usado na apresentação:

```powershell
php artisan tinker --execute="App\Models\User::create(['name' => 'Administrador', 'email' => 'admin@email.com', 'password' => '12345678']);"
```

- E-mail: `admin@email.com`
- Senha: `12345678`

O `npm install` não é necessário. As telas do sistema usam o CSS que já está em `public/css`.

O e-mail da venda sai pela conta configurada em `MAIL_USERNAME` no arquivo `.env`. Esse arquivo não vai no clone. Quem clonar o projeto precisa colocar o próprio e-mail, a senha de app do Gmail e `MAIL_MAILER=smtp`.

Para encerrar o servidor, volte no terminal e pressione `Ctrl+C`.

## Como executar se o projeto já está configurado

Na pasta `projeto`:

```powershell
php artisan serve
```

Abra [http://127.0.0.1:8000](http://127.0.0.1:8000) e entre com o usuário já cadastrado.

## Como testar o fluxo

1. Cadastre uma categoria com margem, por exemplo Informática com 40%.
2. Cadastre um produto nessa categoria, com valor de compra e estoque, e anexe um arquivo. O valor de venda aparece calculado na listagem.
3. Altere a margem da categoria e confira o novo valor de venda do produto.
4. Cadastre um cliente, um fornecedor e uma forma de pagamento com dois itens, por exemplo 50% no dia 0 e 50% no dia 30.
5. Grave uma compra, inclua o produto e clique em **Finalizar**. O estoque sobe, o custo e o preço de venda mudam, e surgem as contas a pagar.
6. Grave uma venda do mesmo produto e finalize. O estoque desce, surgem as contas a receber e o e-mail fica em `storage/logs/laravel.log`.
7. Dê baixa em uma conta a pagar e em uma conta a receber.
8. Em **Relatórios**, filtre pela data da venda. Os totais separam não pagos vencidos, não pagos a vencer e pagos.
