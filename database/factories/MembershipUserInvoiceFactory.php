<?php

namespace Database\Factories;

use App\Models\MembershipUserInvoice;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class MembershipUserInvoiceFactory extends Factory
{
    protected $model = MembershipUserInvoice::class;

    public function definition(): array
    {
        return [
            'payment_date' => Carbon::now(),
            'payment_status' => $this->faker->word(),
            'total_amount' => $this->faker->randomFloat(),
            'currency' => 'USD',
            'currency_symbol' => '$',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
