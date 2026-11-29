<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pvs', function (Blueprint $table) {
            $table->softDeletes();

            // Un PV supprimé (soft delete) ne doit pas empêcher d'en redéposer un
            // pour la même filière et la même année : l'unicité est vérifiée dans
            // PvDepotController, uniquement parmi les PV non supprimés.
            $table->dropUnique(['annee', 'filiere_code']);
            $table->index(['annee', 'filiere_code']);
        });
    }

    public function down(): void
    {
        Schema::table('pvs', function (Blueprint $table) {
            $table->dropIndex(['annee', 'filiere_code']);
            $table->unique(['annee', 'filiere_code']);
            $table->dropSoftDeletes();
        });
    }
};
