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
        Schema::create('visitor_facility_access', function (Blueprint $table) {
            $table->bigIncrements('vfa_id');
            $table->unsignedBigInteger('visitor_id');
            $table->unsignedBigInteger('facility_id');
            $table->dateTime('access_time')->useCurrent();
            $table->timestamps();

            $table->foreign('visitor_id')
                ->references('visitor_id')->on('visitors')
                ->onDelete('cascade');
            $table->foreign('facility_id')
                ->references('facility_id')->on('facilities')
                ->onDelete('cascade');
            $table->unique(['visitor_id', 'facility_id', 'access_time'], 'vfa_vid_fid_time_uq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_facility_access');
    }
};
