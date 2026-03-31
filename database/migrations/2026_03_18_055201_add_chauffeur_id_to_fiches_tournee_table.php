<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fiches_tournee', function (Blueprint $table) {
            $table->foreignId('chauffeur_id')->nullable()->after('agent_logistique_id')->constrained('chauffeurs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('fiches_tournee', function (Blueprint $table) {
            $table->dropConstrainedForeignId('chauffeur_id');
        });
    }
};
