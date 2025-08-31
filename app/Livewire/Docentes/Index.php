<?php

namespace App\Livewire\Docentes;
use App\Models\User;

use Livewire\Component;

class Index extends Component
{
    public $docentes;

    public function mount()
    {
        $this->docentes = User::where('rol', 'docente')->get();
    }


    public function render()
    {
        return view('livewire.docentes.index');
    }
}
