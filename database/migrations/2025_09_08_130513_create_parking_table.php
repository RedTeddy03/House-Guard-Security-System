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
        Schema::create('parking', function (Blueprint $table) {
            $table->bigIncrements('parking_id');
            $table->unsignedBigInteger('parkinglot_id');
            $table->unsignedBigInteger('resident_id')->nullable();
            $table->unsignedBigInteger('visitor_id')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->timestamps();

            $table->foreign('parkinglot_id')
                ->references('id')->on('parkinglot');
            $table->foreign('resident_id')
                ->references('resident_id')->on('residents')
                ->onDelete('set null');
            $table->foreign('visitor_id')
                ->references('visitor_id')->on('visitors')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking');
    }
};
