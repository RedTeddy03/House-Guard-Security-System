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
        Schema::table('residents', function (Blueprint $table) {
            // owner / tenant / past_tenant classification for any person who ever stayed in a unit
            $table->enum('resident_type', ['owner', 'tenant', 'past_tenant'])
                ->default('owner')
                ->after('unit_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn('resident_type');
        });
    }
};
