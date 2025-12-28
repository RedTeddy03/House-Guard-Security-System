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
        Schema::create('owners', function (Blueprint $table) {
            $table->bigIncrements('id');
            // Link owner to a resident record (resident_type = owner)
            $table->unsignedBigInteger('resident_id');
            $table->string('address')->nullable();
            $table->text('additional_info')->nullable();
            $table->timestamps();

            $table->foreign('resident_id')
                ->references('resident_id')
                ->on('residents')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};
