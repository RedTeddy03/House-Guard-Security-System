<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (!Schema::hasColumn('facilities', 'type')) {
                $table->enum('type', ['OPEN', 'COURT'])->default('OPEN')->after('capacity');
            }
            if (!Schema::hasColumn('facilities', 'number_of_courts')) {
                $table->integer('number_of_courts')->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (Schema::hasColumn('facilities', 'number_of_courts')) {
                $table->dropColumn('number_of_courts');
            }
            if (Schema::hasColumn('facilities', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
