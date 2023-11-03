<?php

namespace App\Livewire\Forms;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Models\MembershipPlan;
use Livewire\Attributes\Rule;
use Livewire\Form;
use Illuminate\Support\Facades\Config;

class MembershipPlanForm extends Form
{
    public ?MembershipPlan $model;

    #[Rule('required|max:30')]
    public ?string $name;

    #[Rule('required|max:80')]
    public ?string $description;

    #[Rule('required|numeric|min:0')]
    public ?int $words_quota;

    #[Rule('required|numeric|min:0')]
    public ?int $tokens_quota;

    #[Rule('required|numeric|min:1')]
    public ?int $duration_count;

    #[Rule('required')]
    public ?string $duration_metric;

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

    #[Rule('sometimes')]
    public bool $can_repeat_order = false;

    public function setForm(MembershipPlan $plan): void
    {
        $this->model = $plan;
        $this->name = $plan->name;
        $this->description = $plan->description;
        $this->words_quota = $plan->words_quota;
        $this->tokens_quota = $plan->tokens_quota;
        $this->duration_count = $plan->duration_count;
        $this->duration_metric = $plan->duration_metric->asString();
        $this->price = $plan->price;
        $this->price_decimal = $plan->price_decimal;
        $this->discount_price = $plan->discount_price;
        $this->discount_price_decimal = $plan->discount_price_decimal;
        $this->highlight = $plan->highlight;
        $this->can_repeat_order = $plan->can_repeat_order;
    }

    public function store(): MembershipPlan
    {
        $validated = $this->validate();
        $data = array_merge(
            $validated,
            [
                'currency' => WebConfig::Boolean(WebConfigEnum::CurrencyCode),
                'currency_symbol' => WebConfig::Boolean(WebConfigEnum::CurrencySymbol),
            ]
        );

        $plan = MembershipPlan::create($data);
        $this->reset();

        return $plan;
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
