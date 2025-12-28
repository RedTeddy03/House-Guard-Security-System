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
        Schema::create('visitors', function (Blueprint $table) {
            $table->bigIncrements('visitor_id');
            $table->string('visitor_code', 50);
            $table->unsignedBigInteger('resident_id');
            $table->string('name', 100)->nullable();
            $table->enum('visitor_type', ['Relative', 'Family', 'Guest', 'Contractor', 'Maintenance'])->nullable();
            $table->string('ic_passport', 50);
            $table->string('phone', 22);
            $table->enum('vehicle_type', ['Car', 'Motorcycle', 'Lorry', 'Van'])->nullable();
            $table->string('vehicle_no', 20)->nullable();
            $table->string('purpose', 255)->nullable();
            $table->timestamps();

            $table->foreign('resident_id')
                ->references('resident_id')->on('residents')
                ->onDelete('cascade');
            $table->unique('visitor_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
