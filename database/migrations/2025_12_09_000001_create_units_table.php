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
        Schema::create('units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('unit_number', 50)->unique();
            // Link to existing residents table (primary key: resident_id)
            $table->unsignedBigInteger('current_resident_id')->nullable();
            $table->enum('ownership_status', ['owner', 'rented'])->default('owner');
            $table->timestamps();

            $table->foreign('current_resident_id')
                ->references('resident_id')
                ->on('residents')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
