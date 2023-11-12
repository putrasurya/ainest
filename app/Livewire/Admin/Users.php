<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    public string $input_search = '';
    protected bool $searching = false;

    public function search_user(): void
    {
        $this->searching = '' !== trim($this->input_search);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        if ($this->searching) {
            $users = User::where('username', 'like', $this->input_search.'%')->paginate(25);
        } else {
            $users = User::orderBy('created_at', 'desc')->paginate(25);
        }

        return view('livewire.admin.users', [
            'users' => $users
        ]);
    }
}
