@extends('template')

@section('titulo', 'Visão geral')

@section('conteudo')
<div class="page-heading">
  <div>
    <p class="eyebrow">GESTÃO COMERCIAL</p>
    <h1>Visão geral</h1>
    <p class="page-subtitle">Compras, vendas e contas do sistema.</p>
  </div>
  <div class="heading-actions">
    <a class="button button-primary" href="{{ url('venda/novo') }}">Nova venda</a>
    <a class="button button-light" href="{{ url('compra/novo') }}">Nova compra</a>
  </div>
</div>

<div class="stats-grid">
  <article class="stat-card">
    <div class="stat-top"><span>Vendas</span><span class="stat-icon"><i data-lucide="trending-up"></i></span></div>
    <strong>R$ {{ number_format($total_vendas, 2, ',', '.') }}</strong>
  </article>
  <article class="stat-card teal">
    <div class="stat-top"><span>Compras</span><span class="stat-icon"><i data-lucide="shopping-cart"></i></span></div>
    <strong>R$ {{ number_format($total_compras, 2, ',', '.') }}</strong>
  </article>
  <article class="stat-card green">
    <div class="stat-top"><span>A receber</span><span class="stat-icon"><i data-lucide="circle-dollar-sign"></i></span></div>
    <strong>R$ {{ number_format($total_receber, 2, ',', '.') }}</strong>
  </article>
  <article class="stat-card orange">
    <div class="stat-top"><span>A pagar</span><span class="stat-icon"><i data-lucide="wallet"></i></span></div>
    <strong>R$ {{ number_format($total_pagar, 2, ',', '.') }}</strong>
  </article>
</div>

<section class="panel">
  <div class="panel-heading">
    <div>
      <h2><i data-lucide="package"></i>Cadastros</h2>
    </div>
  </div>
  <div class="stock-list">
    <div class="stock-row"><i data-lucide="boxes"></i><span>Produtos</span><strong>{{ $qtd_produtos }}</strong></div>
    <div class="stock-row"><i data-lucide="folder"></i><span>Categorias</span><strong>{{ $qtd_categorias }}</strong></div>
    <div class="stock-row"><i data-lucide="truck"></i><span>Fornecedores</span><strong>{{ $qtd_fornecedores }}</strong></div>
    <div class="stock-row"><i data-lucide="users"></i><span>Clientes</span><strong>{{ $qtd_clientes }}</strong></div>
  </div>
</section>
@endsection
