<?php

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Compra;
use App\Models\Forma_pagamento;
use App\Models\Fornecedor;
use App\Models\Produto;
use App\Models\Venda;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
            $table->decimal('margem_lucro', 8, 2);
            $table->timestamps();
        });

        Schema::create('produto', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
            $table->decimal('valor_compra', 10, 2);
            $table->decimal('valor_venda', 10, 2);
            $table->foreignIdFor(Categoria::class);
            $table->integer('quantidade_estoque');
            $table->string('arquivo');
            $table->timestamps();
        });

        Schema::create('fornecedor', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('documento');
            $table->string('email');
            $table->string('endereco');
            $table->string('telefone');
            $table->timestamps();
        });

        Schema::create('cliente', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('documento');
            $table->string('email');
            $table->string('endereco');
            $table->string('telefone');
            $table->timestamps();
        });

        Schema::create('forma_pagamento', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
            $table->integer('numero_parcelas');
            $table->timestamps();
        });

        Schema::create('forma_pagamento_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Forma_pagamento::class);
            $table->decimal('porcentagem', 8, 2);
            $table->integer('dia');
            $table->timestamps();
        });

        Schema::create('compra', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignIdFor(Fornecedor::class);
            $table->date('data');
            $table->foreignIdFor(Forma_pagamento::class);
            $table->decimal('valor', 10, 2);
            $table->timestamps();
        });

        Schema::create('compra_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Compra::class);
            $table->foreignIdFor(Produto::class);
            $table->integer('quantidade');
            $table->decimal('valor_unitario', 10, 2);
            $table->decimal('valor_total', 10, 2);
            $table->timestamps();
        });

        Schema::create('conta_pagar', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignIdFor(Fornecedor::class);
            $table->foreignIdFor(Compra::class);
            $table->date('data_vencimento');
            $table->decimal('valor', 10, 2);
            $table->date('data_pagamento')->nullable();
            $table->string('situacao');
            $table->timestamps();
        });

        Schema::create('venda', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignIdFor(Cliente::class);
            $table->date('data');
            $table->foreignIdFor(Forma_pagamento::class);
            $table->decimal('valor', 10, 2);
            $table->timestamps();
        });

        Schema::create('venda_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Venda::class);
            $table->foreignIdFor(Produto::class);
            $table->integer('quantidade');
            $table->decimal('valor_unitario', 10, 2);
            $table->decimal('valor_total', 10, 2);
            $table->timestamps();
        });

        Schema::create('conta_receber', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignIdFor(Cliente::class);
            $table->foreignIdFor(Venda::class);
            $table->date('data_vencimento');
            $table->decimal('valor', 10, 2);
            $table->date('data_pagamento')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conta_receber');
        Schema::dropIfExists('venda_item');
        Schema::dropIfExists('venda');
        Schema::dropIfExists('conta_pagar');
        Schema::dropIfExists('compra_item');
        Schema::dropIfExists('compra');
        Schema::dropIfExists('forma_pagamento_item');
        Schema::dropIfExists('forma_pagamento');
        Schema::dropIfExists('cliente');
        Schema::dropIfExists('fornecedor');
        Schema::dropIfExists('produto');
        Schema::dropIfExists('categoria');
    }
};
