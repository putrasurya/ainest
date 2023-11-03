<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description');
            $table->integer('duration_count');
            $table->string('duration_metric');
            $table->unsignedInteger('words_quota');
            $table->unsignedInteger('tokens_quota');
            $table->integer('price');
            $table->integer('price_decimal')->default(0);
            $table->integer('discount_price')->nullable();
            $table->integer('discount_price_decimal')->nullable();
            $table->string('currency');
            $table->string('currency_symbol');
            $table->boolean('highlight')->default(false);
            $table->boolean('can_repeat_order')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });

        DB::table('membership_plans')->insert([
            'name' => 'Free',
            'description' => 'For Testing',
            'duration_count' => 1,
            'duration_metric' => 'month',
            'words_quota' => 10000,
            'tokens_quota' => 10000,
            'price' => 0,
            'currency' => 'USD',
            'currency_symbol' => '$',
            'can_repeat_order' => false
        ]);

        DB::table('membership_plans')->insert([
            'name' => 'Pro',
            'description' => 'Professional',
            'duration_count' => 1,
            'duration_metric' => 'month',
            'words_quota' => 1000000,
            'tokens_quota' => 1000000,
            'price' => 5,
            'currency' => 'USD',
            'currency_symbol' => '$',
            'can_repeat_order' => true,
            'highlight' => true
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
