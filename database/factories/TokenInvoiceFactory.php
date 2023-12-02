<?php

namespace Database\Factories;

use App\Models\TokenInvoice;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TokenInvoiceFactory extends Factory
{
    protected $model = TokenInvoice::class;

    public function definition(): array
    {
        return [
            'payment_date' => Carbon::now(),
            'payment_status' => $this->faker->word(),
            'currency' => $this->faker->word(),
            'currency_symbol' => $this->faker->word(),
            'payment_gateway' => $this->faker->word(),
            'payment_gateway_identifier' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
