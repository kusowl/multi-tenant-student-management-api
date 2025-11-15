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
        Schema::create('institute_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(User::class)
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('image')->nullable();

            $table->string('institute_name', 255)->nullable();
            $table->string('registration_number', 100)->nullable();

            $table->string('owner_name', 255)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('address', 500)->nullable();

            $table->integer('established_year')->nullable();
            $table->string('website', 255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institute_profiles');
    }
};
