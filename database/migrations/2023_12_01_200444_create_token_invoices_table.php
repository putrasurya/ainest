<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('token_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('token');
            $table->decimal('total_amount');
            $table->dateTime('payment_date')->nullable();
            $table->string('payment_status');
            $table->string('currency');
            $table->string('currency_symbol');
            $table->string('payment_gateway')->nullable();
            $table->string('payment_gateway_identifier')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('token_pricing_id')
                ->constrained();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_invoices');
    }
};
