<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('courts')) {
            Schema::create('courts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('facility_id');
                $table->unsignedInteger('court_number');
                $table->timestamps();

                $table->foreign('facility_id')
                    ->references('facility_id')->on('facilities')
                    ->onDelete('cascade');
                $table->unique(['facility_id', 'court_number']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};
