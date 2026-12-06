<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Compra;
use App\Models\Conta_pagar;
use App\Models\Conta_receber;
use App\Models\Forma_pagamento;
use App\Models\Forma_pagamento_item;
use App\Models\Fornecedor;
use App\Models\Produto;
use App\Models\User;
use App\Models\Venda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FluxoGestaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_fluxo_de_compra_e_venda(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $categoria = new Categoria();
        $categoria->descricao = 'Informatica';
        $categoria->margem_lucro = 50;
        $categoria->save();

        $this->post('/produto/salvar', [
            'id' => 0,
            'descricao' => 'Mouse',
            'valor_compra' => 10,
            'quantidade_estoque' => 5,
            'categoria_id' => $categoria->id,
        ])->assertRedirect('produto/listar');

        $produto = Produto::first();
        $this->assertEquals(15, (float) $produto->valor_venda);

        $this->post('/categoria/salvar', [
            'id' => $categoria->id,
            'descricao' => 'Informatica',
            'margem_lucro' => 100,
        ])->assertRedirect('categoria/listar');

        $produto->refresh();
        $this->assertEquals(20, (float) $produto->valor_venda);

        $fornecedor = new Fornecedor();
        $fornecedor->nome = 'Alfa';
        $fornecedor->documento = '00';
        $fornecedor->email = 'alfa@email.com';
        $fornecedor->endereco = 'Rua 1';
        $fornecedor->telefone = '3333';
        $fornecedor->save();

        $cliente = new Cliente();
        $cliente->nome = 'Maria';
        $cliente->documento = '111';
        $cliente->email = 'maria@email.com';
        $cliente->endereco = 'Rua 2';
        $cliente->telefone = '9999';
        $cliente->save();

        $forma = new Forma_pagamento();
        $forma->descricao = '2x';
        $forma->numero_parcelas = 2;
        $forma->save();

        foreach ([[50, 0], [50, 30]] as [$porcentagem, $dia]) {
            $item = new Forma_pagamento_item();
            $item->forma_pagamento_id = $forma->id;
            $item->porcentagem = $porcentagem;
            $item->dia = $dia;
            $item->save();
        }

        $this->post('/compra/salvar', [
            'id' => 0,
            'documento' => 'C1',
            'fornecedor_id' => $fornecedor->id,
            'data' => '2026-12-01',
            'forma_pagamento_id' => $forma->id,
        ])->assertRedirect();

        $compra = Compra::first();

        $this->post('/compra/itens/salvar', [
            'id' => 0,
            'compra_id' => $compra->id,
            'produto_id' => $produto->id,
            'quantidade' => 2,
            'valor_unitario' => 12,
        ])->assertRedirect('compra/itens/'.$compra->id);

        $produto->refresh();
        $compra->refresh();
        $this->assertEquals(7, $produto->quantidade_estoque);
        $this->assertEquals(12, (float) $produto->valor_compra);
        $this->assertEquals(24, (float) $produto->valor_venda);
        $this->assertEquals(24, (float) $compra->valor);

        $this->get('/compra/finalizar/'.$compra->id)->assertRedirect('conta_pagar/listar');
        $this->assertCount(2, Conta_pagar::all());
        $this->assertEquals(12, (float) Conta_pagar::first()->valor);

        $this->post('/venda/salvar', [
            'id' => 0,
            'documento' => 'V1',
            'cliente_id' => $cliente->id,
            'data' => '2026-12-02',
            'forma_pagamento_id' => $forma->id,
        ])->assertRedirect();

        $venda = Venda::first();
        $this->post('/venda/itens/salvar', [
            'id' => 0,
            'venda_id' => $venda->id,
            'produto_id' => $produto->id,
            'quantidade' => 1,
        ])->assertRedirect('venda/itens/'.$venda->id);

        $produto->refresh();
        $venda->refresh();
        $this->assertEquals(6, $produto->quantidade_estoque);
        $this->assertEquals(24, (float) $venda->valor);

        $this->get('/venda/finalizar/'.$venda->id)->assertRedirect('conta_receber/listar');
        $this->assertCount(2, Conta_receber::all());

        $this->get('/conta_receber/relatorio?inicio=2026-12-02&fim=2026-12-02')
            ->assertOk()
            ->assertSee('V1');
        $this->get('/conta_receber/relatorio?inicio=2026-12-03&fim=2026-12-03')
            ->assertOk()
            ->assertDontSee('V1');
        $this->get('/')->assertOk();
        $this->get('/produto/listar')->assertOk();
        $this->get('/conta_pagar/baixar/'.Conta_pagar::first()->id)->assertRedirect('conta_pagar/listar');
        $this->assertEquals('Pago', Conta_pagar::first()->situacao);
    }
}
