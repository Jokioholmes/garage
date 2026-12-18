<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicules', function (Blueprint $table) {
            $table->foreignId('active_reparation_id')
                ->nullable()
                ->after('status')
                ->constrained('reparations')
                ->nullOnDelete();
        });

        DB::table('vehicules')
            ->where('status', 'reparation')
            ->orderBy('id')
            ->each(function (object $vehicule): void {
                $reparationId = DB::table('reparations')
                    ->where('vehicule_id', $vehicule->id)
                    ->orderByDesc('date')
                    ->orderByDesc('id')
                    ->value('id');

                if ($reparationId !== null) {
                    DB::table('vehicules')
                        ->where('id', $vehicule->id)
                        ->update(['active_reparation_id' => $reparationId]);
                } else {
                    DB::table('vehicules')
                        ->where('id', $vehicule->id)
                        ->update(['status' => 'disponible']);
                }
            });
    }

    public function down(): void
    {
        Schema::table('vehicules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('active_reparation_id');
        });
    }
};
