<?php

use App\Models\User;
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
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('image')->nullable();

            $table->date('dob')->nullable();
            $table->string('gender', 20)->nullable();

            $table->string('phone', 20)->nullable();
            $table->string('address', 500)->nullable();

            $table->string('subject', 255)->nullable();
            $table->integer('experience_years')->nullable();
            $table->string('qualification', 255)->nullable();
            $table->text('bio')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_profiles');
    }
};
