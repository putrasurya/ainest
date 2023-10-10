<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('membership_user_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('words_used')->default(0);
            $table->unsignedInteger('tokens_used')->default(0);
            $table->dateTime('expiration_at');
            $table->softDeletes();
            $table->timestamps();

            $table->foreignId('membership_plan_id')
                ->constrained();

            $table->foreignId('membership_user_invoice_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_user_plans');
    }
};
