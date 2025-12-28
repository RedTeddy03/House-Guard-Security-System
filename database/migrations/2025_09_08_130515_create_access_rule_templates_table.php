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
        Schema::create('access_rule_templates', function (Blueprint $table) {
            $table->bigIncrements('art_id');
            $table->unsignedBigInteger('rule_id');
            $table->unsignedBigInteger('template_id');
            $table->timestamps();

            $table->foreign('rule_id')
                ->references('rule_id')->on('access_rules')
                ->onDelete('cascade');
            $table->foreign('template_id')
                ->references('template_id')->on('templates')
                ->onDelete('cascade');
            $table->unique(['rule_id', 'template_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_rule_templates');
    }
};
