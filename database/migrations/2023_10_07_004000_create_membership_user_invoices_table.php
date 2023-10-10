<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('membership_user_invoices', function (Blueprint $table) {
            $table->id();
            $table->dateTime('payment_date')->nullable();
            $table->string('payment_status');
            $table->decimal('total_amount');
            $table->string('currency');
            $table->string('currency_symbol');
            $table->string('payment_gateway')->nullable();
            $table->string('payment_gateway_identifier')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreignId('membership_plan_id')
                ->constrained();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_user_invoices');
    }
};
