<?php

namespace App\Livewire\Tarefa;

use Livewire\Component;

class Create extends Component
{
    public string $nome = '';
    public string $data_hora = '';
    public string $descricao = '';

    protected function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'data_hora' => 'required|date',
            'descricao' => 'nullable|string|max:5000',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // TODO: persist the validated task to the database once a Tarefa model exists
        session()->flash('message', 'Tarefa criada com sucesso!');
        $this->reset(['nome', 'data_hora', 'descricao']);
    }

    public function render()
    {
        return view('livewire.tarefa.create');
    }
}
