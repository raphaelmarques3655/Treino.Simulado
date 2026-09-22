<div class="container py-4">
    <!-- Cabeçalho com Botões de Ação -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h1 class="h2 fw-bold text-dark mb-1">Dashboard de Estoque</h1>
            <p class="text-muted small mb-0">Visão geral das movimentações e produtos.</p>
        </div>
        
        <!-- Botões de Navegação Rápidos -->
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="/produto" class="btn btn-secondary shadow-sm">
                Produtos Cadastrados
            </a>
            <a href="/produto/create" class="btn btn-primary shadow-sm">
                Novo Produto
            </a>
            <a href="/movimentacao/create" class="btn btn-outline-dark shadow-sm">
                Nova Movimentação
            </a>
        </div>
    </div>

    <!-- Indicadores (Cards) -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Produtos -->
        <div class="col-12 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold small tracking-wider">Produtos Cadastrados</span>
                        <h3 class="fw-bold text-dark m-0 mt-2">{{ $totalProdutos }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Entradas -->
        <div class="col-12 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold small tracking-wider">Total de Entradas</span>
                        <h3 class="fw-bold text-success m-0 mt-2">{{ $totalEntradas }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Saídas -->
        <div class="col-12 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold small tracking-wider">Total de Saídas</span>
                        <h3 class="fw-bold text-danger m-0 mt-2">{{ $totalSaidas }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela de Últimas Atividades -->
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-light border-0 py-3">
            <h5 class="card-title fw-bold text-secondary m-0">Últimas Movimentações</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light text-uppercase fs-7 text-muted">
                    <tr>
                        <th class="px-4 py-3">Data</th>
                        <th class="px-4 py-3">Produto</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Qtd</th>
                        <th class="px-4 py-3">Usuário</th>
                    </tr>
                </thead>
                <tbody class="text-secondary fs-6">
                    @forelse($ultimasMovimentacoes as $movimentacao)
                        <tr>
                            <td class="px-4 py-3">
                                {{ \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 fw-semibold text-dark">
                                {{ $movimentacao->produto->nome ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge rounded-pill {{ $movimentacao->tipo === 'entrada' ? 'bg-success text-white' : 'bg-danger text-white' }} px-3 py-1 text-capitalize">
                                    {{ $movimentacao->tipo }}
                                </span>
                            </td>
                            <td class="px-4 py-3 fw-bold">
                                {{ $movimentacao->quantidade }}
                            </td>
                            <td class="px-4 py-3 text-muted">
                                {{ $movimentacao->user->name ?? 'Sistema' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Nenhuma movimentação registrada recentemente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
