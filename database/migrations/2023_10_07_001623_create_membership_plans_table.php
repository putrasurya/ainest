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
            $table->integer('subscription_duration');
            $table->string('duration_metric');
            $table->unsignedInteger('words_quota');
            $table->unsignedInteger('tokens_quota');
            $table->decimal('price');
            $table->decimal('discount_price')->nullable();
            $table->string('currency');
            $table->boolean('is_recommended')->default(false);
            $table->boolean('can_repeat_order');
            $table->softDeletes();
            $table->timestamps();
        });

        DB::table('membership_plans')->insert([
            'name' => 'Free',
            'description' => 'For Testing',
            'subscription_duration' => 1,
            'duration_metric' => 'months',
            'words_quota' => 10000,
            'tokens_quota' => 10000,
            'price' => 0,
            'currency' => 'USD',
            'can_repeat_order' => false
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
