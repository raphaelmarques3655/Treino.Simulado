<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Produto;
use App\Models\Movimentacao;

class Dashboard extends Component
{
    public function render()
    {
        // 1. Conta o total de produtos cadastrados
        $totalProdutos = Produto::count();

        // 2. Soma as quantidades de entradas e saídas
        $totalEntradas = Movimentacao::where('tipo', 'entrada')->sum('quantidade');
        $totalSaidas = Movimentacao::where('tipo', 'saida')->sum('quantidade');

        // 3. Puxa as últimas movimentações usando os relacionamentos que você criou no Model
        $ultimasMovimentacoes = Movimentacao::with(['produto', 'user'])
            ->latest('data_movimentacao') // Ordena pela data da movimentação
            ->take(5)
            ->get();

        // 4. Envia tudo para a View do Bootstrap
        return view('livewire.dashboard.dashboard', [
            'totalProdutos' => $totalProdutos,
            'totalEntradas' => $totalEntradas,
            'totalSaidas' => $totalSaidas,
            'ultimasMovimentacoes' => $ultimasMovimentacoes,
        ]);
    }
}
