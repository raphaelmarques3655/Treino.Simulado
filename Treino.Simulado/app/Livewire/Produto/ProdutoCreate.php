<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{   
    
    public $nome;
    public $valor;
    public $cor;
    public $validade;
    public $textura;
    public $peso;
    public $qtd_estoque;
    public $qtd_minima;
    public $produtoId;

    public function store(){
        Produto::create([
            'nome' => $this->nome,
            'valor' => $this->valor,
            'cor' => $this->cor,
            'validade' => $this->validade,
            'textura' => $this->textura,
            'peso' => $this->peso,
            'qtd_estoque' => $this->qtd_estoque,
            'qtd_minima' => $this->qtd_minima,
            
        ]);

        session()->flash('success', 'Cadastrado');
        return redirect()->route('produto.index');
    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}