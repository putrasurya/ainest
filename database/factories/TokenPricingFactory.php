<?php

namespace Database\Factories;

use App\Models\TokenPricing;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class TokenPricingFactory extends Factory
{
    protected $model = TokenPricing::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'token' => Str::random(10),
            'price' => $this->faker->randomNumber(),
            'price_decimal' => $this->faker->randomNumber(),
            'discount_price' => $this->faker->randomNumber(),
            'discount_price_decimal' => $this->faker->randomNumber(),
            'currency' => $this->faker->word(),
            'currency_symbol' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
