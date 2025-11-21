<?php

use App\Enums\BatchModes;
use App\Enums\BatchStatus;
use App\Models\InstituteProfile;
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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->foreignIdFor(InstituteProfile::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->string('code')->unique();
            $table->bigInteger('code_number');
            $table->integer('capacity');
            $table->enum('mode', BatchModes::toArray());
            $table->enum('status', BatchStatus::toArray());
            $table->integer('duration');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('current_price')->nullable(); // Price may be decided later
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
