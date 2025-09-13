<?php

namespace App\Livewire\User;
use App\Models\User;
use Livewire\Component;

class Table extends Component
{
    public $users;
    public function mount()
    {
        $this->users = User::limit(5)->get();
    }

    public function render()
    {
        return view('livewire.user.table');
    }
}
