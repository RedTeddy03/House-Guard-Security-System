<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('facility_id');
                $table->unsignedBigInteger('court_id')->nullable();
                $table->date('booking_date');
                $table->time('start_time');
                $table->time('end_time');
                $table->unsignedInteger('pax')->nullable();
                $table->unsignedBigInteger('resident_id');
                $table->timestamps();

                $table->foreign('facility_id')
                    ->references('facility_id')->on('facilities')
                    ->onDelete('cascade');
                $table->foreign('court_id')
                    ->references('id')->on('courts')
                    ->onDelete('cascade');
                $table->foreign('resident_id')
                    ->references('resident_id')->on('residents')
                    ->onDelete('cascade');

                $table->index(['facility_id', 'booking_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
