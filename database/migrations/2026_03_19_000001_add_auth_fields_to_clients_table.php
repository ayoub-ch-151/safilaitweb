<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'email')) {
                $table->string('email')->nullable()->after('longitude');
                $table->unique('email');
            }
            if (!Schema::hasColumn('clients', 'password')) {
                $table->string('password')->after('email');
            }
            if (!Schema::hasColumn('clients', 'approuve')) {
                $table->boolean('approuve')->default(false)->after('password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'email')) {
                $table->dropUnique(['email']);
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('clients', 'password')) {
                $table->dropColumn('password');
            }
        });
    }
};
