<?php

namespace App\Livewire\Admin;

use App\Actions\Commands\CreateTokenGiftInvoice;
use App\Actions\Commands\CreateTokenInvoice;
use App\Enums\PaymentStatusEnum;
use App\Helpers\Helper;
use App\Models\TokenPricing;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    public Collection $tokens;

    public string $input_search = '';
    protected bool $searching = false;

    public bool $gift_token_dialog = false;
    public string $gift_name = '';
    public string $gift_username = '';
    public int $gift_token_id;
    public int $gift_user_id;
    public bool $gift_sending = false;
    public bool $gift_sent = false;

    public function mount(): void
    {
        $this->tokens = TokenPricing::orderBy('price')->get();
    }

    public function search_user(): void
    {
        $this->searching = '' !== trim($this->input_search);
    }

    public function gift_token_for(int $user_id): void
    {
        if (Helper::IsDemoMode()) return;
        $user = User::findOrFail($user_id);
        $this->gift_user_id = $user_id;
        $this->gift_name = $user->name;
        $this->gift_username = $user->username;
        $this->gift_token_dialog = true;
        $this->gift_sent = false;
        $this->gift_sending = false;
    }

    public function gift_token_send(int $token_id): void
    {
        if (Helper::IsDemoMode()) return;
        $this->gift_sending = true;
        $this->gift_token_id = $token_id;
        $this->js('$wire.__sending_token()');
    }

    public function __sending_token(): void
    {
        if (Helper::IsDemoMode()) return;
        $token = TokenPricing::findOrFail($this->gift_token_id);
        $user = User::findOrFail($this->gift_user_id);

        app(CreateTokenGiftInvoice::class)($user, $token);

        $this->gift_sent = true;
        $this->gift_sending = false;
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
