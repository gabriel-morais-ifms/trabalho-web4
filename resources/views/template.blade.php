<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão Comercial</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-layout">
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="{{ url('/') }}">
        <span class="brand-icon"><i data-lucide="shopping-cart"></i></span>
        <span class="brand-text">
          <strong>Gestão Comercial</strong>
          <small>Sistema de compras e vendas</small>
        </span>
      </a>

      <nav class="sidebar-nav" aria-label="Navegação principal">
        <span class="nav-heading">PRINCIPAL</span>
        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}"><i data-lucide="layout-dashboard"></i>Visão geral</a>
        <a class="nav-link {{ request()->is('produto', 'produto/*') ? 'active' : '' }}" href="{{ url('produto/listar') }}"><i data-lucide="package"></i>Produtos</a>
        <a class="nav-link {{ request()->is('categoria', 'categoria/*') ? 'active' : '' }}" href="{{ url('categoria/listar') }}"><i data-lucide="tags"></i>Categorias</a>
        <a class="nav-link {{ request()->is('cliente', 'cliente/*') ? 'active' : '' }}" href="{{ url('cliente/listar') }}"><i data-lucide="users"></i>Clientes</a>
        <a class="nav-link {{ request()->is('fornecedor', 'fornecedor/*') ? 'active' : '' }}" href="{{ url('fornecedor/listar') }}"><i data-lucide="truck"></i>Fornecedores</a>
        <a class="nav-link {{ request()->is('forma_pagamento', 'forma_pagamento/*') ? 'active' : '' }}" href="{{ url('forma_pagamento/listar') }}"><i data-lucide="banknote"></i>Formas de pagamento</a>

        <span class="nav-divider"></span>
        <span class="nav-heading">MOVIMENTAÇÕES</span>
        <a class="nav-link {{ request()->is('compra', 'compra/*') ? 'active' : '' }}" href="{{ url('compra/listar') }}"><i data-lucide="shopping-basket"></i>Compras</a>
        <a class="nav-link {{ request()->is('venda', 'venda/*') ? 'active' : '' }}" href="{{ url('venda/listar') }}"><i data-lucide="receipt"></i>Vendas</a>
        <a class="nav-link {{ request()->is('conta_pagar', 'conta_pagar/*') ? 'active' : '' }}" href="{{ url('conta_pagar/listar') }}"><i data-lucide="credit-card"></i>Contas a pagar</a>
        <a class="nav-link {{ request()->is('conta_receber/listar') || request()->is('conta_receber/baixar/*') ? 'active' : '' }}" href="{{ url('conta_receber/listar') }}"><i data-lucide="wallet"></i>Contas a receber</a>

        <span class="nav-divider"></span>
        <span class="nav-heading">ANÁLISES</span>
        <a class="nav-link {{ request()->is('conta_receber/relatorio') ? 'active' : '' }}" href="{{ url('conta_receber/relatorio') }}"><i data-lucide="chart-no-axes-combined"></i>Relatórios</a>
      </nav>

      <div class="sidebar-footer">
        <img src="{{ asset('img/ifms.png') }}" class="ifms-symbol" alt="Logo IFMS">
        <span><strong>Instituto Federal</strong><small>Mato Grosso do Sul</small></span>
      </div>
    </aside>

    <main class="main-area">
      <header class="topbar">
        <button class="icon-button mobile-menu" id="menuToggle" type="button" aria-label="Abrir menu"><i data-lucide="menu"></i></button>
        <div class="breadcrumb">
          <i data-lucide="house"></i>
          <span>Início</span>
          <b>/</b>
          <strong>@yield('titulo', 'Visão geral')</strong>
        </div>
        <span class="profile-button">
          <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
          <span class="profile-copy"><strong>{{ auth()->user()->name }}</strong></span>
        </span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="button button-light button-small" type="submit">Sair</button>
        </form>
      </header>

      <section class="page-content">
        @yield('conteudo')
      </section>

      <footer class="page-footer">
        <span>Gestão Comercial</span>
        <span>Instituto Federal de Mato Grosso do Sul</span>
      </footer>
    </main>
  </div>

  <script>
    document.getElementById('menuToggle').addEventListener('click', function () {
      document.getElementById('sidebar').classList.toggle('open');
    });

    document.querySelectorAll('.delete').forEach(function (botao) {
      botao.addEventListener('click', function (event) {
        if (!confirm('Deseja excluir este registro?')) {
          event.preventDefault();
        }
      });
    });

    if (window.lucide) {
      lucide.createIcons();
    }
  </script>
</body>
</html>
