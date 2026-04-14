<div class="mt-5">
    <div class="card">
        <h5 class="card-header"> Cadastro de Tarefas</h5>
        <div class="card-body">
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif

            <form wire:submit="save">
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control @error('nome') is-invalid @enderror"
                    wire:model="nome" id="nome" placeholder="Ex..: Estudar...">
                    @error('nome')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="data_hora" class="form-label">Data de Tarefa</label>
                    <input type="datetime-local" class="form-control @error('data_hora') is-invalid @enderror" id="data_hora"
                    wire:model="data_hora">
                    @error('data_hora')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                     <label for="descricao" class="form-label">Descrição</label>
                     <textarea class="form-control @error('descricao') is-invalid @enderror" id="descricao" rows="4"
                     wire:model="descricao"></textarea>
                    @error('descricao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
