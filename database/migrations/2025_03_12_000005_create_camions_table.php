<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camions', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->decimal('capacite', 10, 2)->nullable(); // e.g. tonnage
            $table->string('etat')->default('disponible'); // disponible | en_utilisation | en_maintenance
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camions');
    }
};
