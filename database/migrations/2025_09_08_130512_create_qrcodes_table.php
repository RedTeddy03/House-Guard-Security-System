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
        Schema::create('qrcodes', function (Blueprint $table) {
            $table->bigIncrements('qrcode_id');
            $table->unsignedBigInteger('visitor_id');
            $table->string('content', 255)->unique();
            $table->string('qr_image_url', 255)->nullable();
            $table->dateTime('issued_at')->useCurrent();
            $table->dateTime('expires_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('visitor_id')
                ->references('visitor_id')->on('visitors')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qrcodes');
    }
};
