<?php

namespace App\Livewire\Alumnos;
use App\Models\User;

use Livewire\Component;

class Index extends Component
{

    public $alumnos;

    public function mount()
    {
        $this->alumnos = User::where('rol', 'alumno')->get();

    }


    public function render()
    {
        return view('livewire.alumnos.index');
    }
}
