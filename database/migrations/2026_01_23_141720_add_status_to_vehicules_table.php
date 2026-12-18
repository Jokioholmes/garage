<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicules', function (Blueprint $table) {
            $table->string('status')->default('disponible')->after('modele');
        });
    }

    public function down(): void
    {
        Schema::table('reparations', function (Blueprint $table) {
            $table->dropUnique('reparations_one_active_per_vehicle');
        });

        Schema::table('vehicules', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
