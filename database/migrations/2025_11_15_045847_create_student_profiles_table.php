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
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(User::class)
                ->unique()
                ->constrained()
                ->cascadeOnDelete();
            $table->string('image', 255)->nullable();
            $table->date('dob');
            $table->enum('gender', ['male', 'female', 'other']);

            $table->string('phone', 20);
            $table->string('address', 500);

            $table->string('grade', 50);
            $table->string('school', 255);

            $table->string('parent_name', 255);
            $table->string('parent_phone', 20);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
