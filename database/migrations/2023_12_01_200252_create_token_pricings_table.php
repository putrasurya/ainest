<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('token_pricings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('token');
            $table->integer('price');
            $table->integer('price_decimal');
            $table->integer('discount_price')->nullable();
            $table->integer('discount_price_decimal')->nullable();
            $table->string('currency');
            $table->string('currency_symbol');
            $table->boolean('highlight')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_pricings');
    }
};
