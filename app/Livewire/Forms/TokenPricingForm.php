<?php

namespace App\Livewire\Forms;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\TokenPricing;
use Livewire\Attributes\Rule;
use Livewire\Form;

class TokenPricingForm extends Form
{
    public ?TokenPricing $model;

    #[Rule('required|max:30')]
    public ?string $name;

    #[Rule('required|numeric|min:0')]
    public ?int $token;

    #[Rule('required|numeric|min:0')]
    public ?int $price;

    #[Rule('nullable|numeric|min:0|max:99')]
    public int $price_decimal = 0;

    #[Rule('nullable|numeric|min:0')]
    public ?int $discount_price;

    #[Rule('nullable|numeric|min:0|max:99')]
    public ?int $discount_price_decimal;

    #[Rule('sometimes')]
    public bool $highlight = false;

    public function setForm(TokenPricing $token): void
    {
        $this->model = $token;
        $this->name = $token->name;
        $this->token = $token->token;
        $this->price = $token->price;
        $this->price_decimal = $token->price_decimal;
        $this->discount_price = $token->discount_price;
        $this->discount_price_decimal = $token->discount_price_decimal;
        $this->highlight = $token->highlight;
    }

    public function store():TokenPricing
    {
        $validated = $this->validate();
        $data = array_merge(
            $validated,
            [
                'currency' => WebConfig::String(WebConfigEnum::CurrencyCode),
                'currency_symbol' => WebConfig::String(WebConfigEnum::CurrencySymbol),
            ]
        );

        $token = TokenPricing::create($data);
        $this->reset();

        return $token;
    }

    public function update(): void
    {
        $validated = $this->validate();
        $data = array_merge(
            $validated,
            [
                'price_decimal' => $validated['price_decimal'] ?? 0,
            ]
        );

        $this->model->update($data);
    }
}
