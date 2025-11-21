<?php

use App\Models\Batch;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('batch_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Batch::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->integer('price');
            $table->date('recorded_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_prices');
    }
};
