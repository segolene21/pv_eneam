<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Met à niveau les bases créées avec l'ancienne version des migrations
 * (pvs.filiere_id / niveau / semestre / session, users.filiere_id).
 * Sur une base neuve, cette migration ne fait rien.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ----- Table pvs -----
        if (Schema::hasColumn('pvs', 'annee_academique_id')) {
            abort_if(DB::table('pvs')->exists(), 500,
                'La table pvs contient des données à l\'ancien format : migration manuelle nécessaire.');

            Schema::table('pvs', function (Blueprint $table) {
                $table->dropForeign(['annee_academique_id']);
                $table->dropForeign(['filiere_id']);
                $table->dropColumn(['annee_academique_id', 'filiere_id', 'niveau', 'semestre', 'session']);
            });

            Schema::table('pvs', function (Blueprint $table) {
                $table->string('annee', 9)->after('id');
                $table->string('filiere_code', 20)->after('annee');
                $table->string('nom_original')->after('fichier_path');
                $table->unique(['annee', 'filiere_code']);
            });
        }

        // ----- Table users : filiere_id -> filiere_code -----
        if (Schema::hasColumn('users', 'filiere_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('filiere_code', 20)->nullable()->after('role');
            });

            // On garde la filière de chaque compte
            DB::table('users')->whereNotNull('filiere_id')->get(['id', 'filiere_id'])
                ->each(function ($u) {
                    $code = DB::table('filieres')->where('id', $u->filiere_id)->value('code');
                    DB::table('users')->where('id', $u->id)->update(['filiere_code' => $code]);
                });

            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['filiere_id']);
                $table->dropColumn('filiere_id');
            });
        }
    }

    public function down(): void
    {
        // Pas de retour vers l'ancien format.
    }
};
