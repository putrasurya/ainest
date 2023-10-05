<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prompt_metrics', function (Blueprint $table) {
            $table->unsignedInteger('total_favorite')->default(0)->index();
            $table->unsignedInteger('total_used')->default(0)->index();
            $table->dateTime('latest_used_timestamp')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();

            $table->foreignId('prompt_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompt_metrics');
    }
};
