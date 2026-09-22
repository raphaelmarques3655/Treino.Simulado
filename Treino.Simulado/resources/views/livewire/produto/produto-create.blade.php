<div class="mt-5">
    <!-- Cabeçalho com o Botão de Voltar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Cadastrar Novo Produto</h2>
        <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
            ⬅️ Voltar
        </button>
    </div>

    <form class="row g-3" wire:submit.prevent='store'>
        <div class="col-12">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" wire:model='nome' placeholder="Nome do Produto">
        </div>
        <div class="col-12">
            <label for="valor" class="form-label">Valor</label>
            <input type="text" class="form-control" id="valor" wire:model='valor' placeholder="R$">
        </div>
        <div class="col-12">
            <label for="validade" class="form-label">Data de Validade</label>
            <input type="date" class="form-control" id="validade" wire:model='validade' placeholder="00/00/0000">
        </div>
        <div class="col-12">
            <label for="cor" class="form-label">Cor</label>
            <input type="text" class="form-control" id="Cor" wire:model='cor' placeholder="Cor">
        </div>
        <div class="col-12">
            <label for="textura" class="form-label">Textura</label>
            <input type="text" class="form-control" id="Textura" wire:model='textura' placeholder="Textura">
        </div>
        <div class="col-12">
            <label for="peso" class="form-label">Peso</label>
            <input type="text" class="form-control" id="peso" wire:model='peso' placeholder="kg">
        </div>
        <div class="col-md-12">
            <label for="qtd_estoque" class="form-label">Qtd. Estoque</label>
            <input type="text" class="form-control" id="qtd_estoque" wire:model='qtd_estoque'>
        </div>
        <div class="col-md-12">
            <label for="qtd_minima" class="form-label">Qtd. Minima</label>
            <input type="text" class="form-control" id="qtd_minima" wire:model='qtd_minima' placeholder="Mín: 5">
        </div>
        
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </form>
</div>
