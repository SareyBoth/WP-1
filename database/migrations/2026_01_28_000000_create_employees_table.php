<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('gender', 20); // male, female, other
            $table->date('dob');
            $table->string('national_id', 50)->nullable();
            $table->string('email')->unique();
            $table->string('phone_number', 30)->nullable();
            $table->text('address')->nullable();
            $table->date('hired_at');
            $table->string('type', 30); // part_time, full_time, contract, intern, etc.
            $table->string('status', 20)->default('active'); // active, inactive
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
