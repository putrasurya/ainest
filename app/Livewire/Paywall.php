<?php

namespace App\Livewire;

use App\Actions\PaymentRepository;
use App\Enums\PaymentStatusEnum;
use App\Models\TokenInvoice;
use App\Models\TokenPricing;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Paywall extends Component
{
    public Collection $tokens;

    private bool $show_paywall = false;
    private TokenPricing $token;

    public function mount(): void
    {
        $this->tokens = TokenPricing::orderBy('price')->get();
    }

    #[Computed]
    private function pricing_exists(): bool
    {
        return TokenPricing::exists();
    }

    #[On('show-paywall')]
    public function showing_paywall(): void
    {
        $this->tokens = TokenPricing::orderBy('price')->get();
        $this->show_paywall = true;
    }

    public function closing_paywall(): void
    {
        $this->show_paywall = false;
    }

    public function purchase(string $token_id): void
    {
        $this->token = $this->tokens->find($token_id);
        $this->processing_checkout();
    }

    protected function processing_checkout(): void
    {
        $invoice = TokenInvoice::create([
            'user_id' => Auth::id(),
            'token_pricing_id' => $this->token->id,
            'token' => $this->token->token,
            'payment_status' => PaymentStatusEnum::Unpaid,
            'total_amount' => $this->token->total_price_topay(),
            'currency' => $this->token->currency,
            'currency_symbol' => $this->token->currency_symbol,
        ]);

        Redirect::away((new PaymentRepository)->CreateCheckoutLink(Auth::user(), $this->token, $invoice));
    }

    public function render()
    {
        return view('livewire.paywall');
    }
}
