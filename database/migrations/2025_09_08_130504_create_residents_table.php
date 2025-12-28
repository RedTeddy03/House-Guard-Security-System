<?php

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
        Schema::create('residents', function (Blueprint $table) {
            $table->bigIncrements('resident_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('unit_no', 20)->nullable();
            $table->string('vehicle_type', 50)->nullable();
            $table->string('vehicle_no_plate', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
