<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chauffeurs', function (Blueprint $table) {
            // Nullable for backward compatibility with existing rows.
            // New chauffeurs created via logistique/chauffeurs/create must set it.
            $table->string('password')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('chauffeurs', function (Blueprint $table) {
            $table->dropColumn('password');
        });
    }
};

