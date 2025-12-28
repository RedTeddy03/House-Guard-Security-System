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
        Schema::create('facilities', function (Blueprint $table) {
            $table->bigIncrements('facility_id');
            $table->unsignedBigInteger('rule_id')->nullable();
            $table->string('name', 100);
            $table->string('location', 100)->nullable();
            $table->integer('capacity')->nullable();
            $table->string('image_url', 255)->nullable();
            $table->foreign('rule_id')
                ->references('rule_id')->on('access_rules')
                ->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
